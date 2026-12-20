<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                New Bill (POS)
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('invoices.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none transition">
                    Bill History
                </a>
                <a href="{{ route('menu.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50 focus:outline-none transition">
                    Menu Management
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-4 p-3 bg-red-100 border border-red-300 text-red-800 rounded-md text-sm">
                    @foreach ($errors->all() as $err)
                        <p>{{ $err }}</p>
                    @endforeach
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- Left: Menu -->
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Available Menu</h3>
                    @php $grouped = $items->groupBy('category'); @endphp
                    @foreach ($grouped as $category => $catItems)
                        <div class="mb-4">
                            <h4 class="font-medium text-gray-600 text-sm uppercase tracking-wide mb-2">{{ $category }}</h4>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($catItems as $item)
                                    <button type="button"
                                        onclick="addItem({{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->price }})"
                                        class="px-3 py-2 bg-blue-50 hover:bg-blue-100 border border-blue-200 text-blue-800 rounded-md text-sm transition font-medium">
                                        {{ $item->name }} — ₹{{ number_format($item->price, 2) }}
                                    </button>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Right: Bill -->
                <div class="bg-white shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b">Current Bill</h3>

                    <form action="{{ route('billing.store') }}" method="POST" id="billForm">
                        @csrf

                        <div class="mb-3">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Customer Name (optional)</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}"
                                   class="w-full border-gray-300 rounded-md shadow-sm px-3 py-2 text-sm" placeholder="Walk-in Customer">
                        </div>

                        <div class="grid grid-cols-2 gap-3 mb-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Order Type</label>
                                <select name="order_type" class="w-full border-gray-300 rounded-md shadow-sm px-3 py-2 text-sm">
                                    <option value="dine_in">Dine-In</option>
                                    <option value="takeaway">Takeaway</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Payment Mode</label>
                                <select name="payment_mode" class="w-full border-gray-300 rounded-md shadow-sm px-3 py-2 text-sm">
                                    <option value="cash">Cash</option>
                                    <option value="upi">UPI</option>
                                    <option value="card">Card</option>
                                </select>
                            </div>
                        </div>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="border-b bg-gray-50 text-xs uppercase text-gray-600">
                                        <th class="py-2 px-2">Item</th>
                                        <th class="py-2 px-2">Price</th>
                                        <th class="py-2 px-2">Qty</th>
                                        <th class="py-2 px-2">Amount</th>
                                        <th class="py-2 px-2"></th>
                                    </tr>
                                </thead>
                                <tbody id="cartBody" class="text-sm"></tbody>
                            </table>
                        </div>

                        <div class="mt-4 pt-3 border-t space-y-2 text-sm">
                            <div class="flex justify-between text-gray-700">
                                <span>Subtotal:</span>
                                <span class="font-semibold">₹<span id="subtotal">0.00</span></span>
                            </div>
                            <div class="flex justify-between items-center text-gray-700">
                                <label>Discount (₹):</label>
                                <input type="number" step="0.01" min="0" name="discount" id="discount"
                                       value="{{ old('discount', 0) }}"
                                       class="w-28 border-gray-300 rounded-md shadow-sm px-2 py-1 text-right text-sm" oninput="recalc()">
                            </div>
                            <div class="flex justify-between text-gray-700">
                                <span>Tax (5%):</span>
                                <span class="font-semibold">₹<span id="tax">0.00</span></span>
                            </div>
                            <div class="flex justify-between text-lg font-bold text-gray-900 pt-2 border-t">
                                <span>Final Payable:</span>
                                <span>₹<span id="total">0.00</span></span>
                            </div>
                        </div>

                        <button type="submit" onclick="return prepareSubmit()"
                                class="mt-4 w-full bg-blue-600 hover:bg-blue-700 text-white py-2.5 px-4 rounded-md font-semibold transition shadow-sm">
                            Save Invoice
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cart = [];

        function addItem(id, name, price) {
            let existing = cart.find(x => x.id === id);
            if (existing) { existing.qty += 1; } else { cart.push({ id, name, price, qty: 1 }); }
            renderCart();
        }

        function removeItem(id) {
            cart = cart.filter(x => x.id !== id);
            renderCart();
        }

        function updateQty(id, qty) {
            qty = parseInt(qty);
            if (qty < 1 || isNaN(qty)) qty = 1;
            let item = cart.find(x => x.id === id);
            if (item) item.qty = qty;
            renderCart();
        }

        function renderCart() {
            let tbody = document.getElementById('cartBody');
            tbody.innerHTML = '';
            cart.forEach(item => {
                let amount = (item.price * item.qty).toFixed(2);
                tbody.innerHTML += `
                    <tr class="border-b">
                        <td class="py-2 px-2 font-medium text-gray-800">${item.name}</td>
                        <td class="py-2 px-2 text-gray-600">₹${item.price.toFixed(2)}</td>
                        <td class="py-2 px-2">
                            <input type="number" min="1" value="${item.qty}"
                                   class="w-16 border-gray-300 rounded-md px-2 py-1 text-sm"
                                   onchange="updateQty(${item.id}, this.value)">
                        </td>
                        <td class="py-2 px-2 font-semibold text-gray-800">₹${amount}</td>
                        <td class="py-2 px-2 text-right">
                            <button type="button" onclick="removeItem(${item.id})"
                                    class="text-red-600 hover:text-red-800 hover:underline text-xs font-medium">Remove</button>
                        </td>
                    </tr>`;
            });
            recalc();
        }

        function recalc() {
            let subtotal = 0;
            cart.forEach(item => subtotal += item.price * item.qty);
            let discount = parseFloat(document.getElementById('discount').value) || 0;
            if (discount > subtotal) discount = subtotal;
            let taxable = subtotal - discount;
            let tax = taxable * 0.05;
            let total = taxable + tax;

            document.getElementById('subtotal').textContent = subtotal.toFixed(2);
            document.getElementById('tax').textContent = tax.toFixed(2);
            document.getElementById('total').textContent = total.toFixed(2);
        }

        function prepareSubmit() {
            if (cart.length === 0) {
                alert('Please add at least one item.');
                return false;
            }
            let form = document.getElementById('billForm');
            cart.forEach((item, index) => {
                let input1 = document.createElement('input');
                input1.type = 'hidden';
                input1.name = `items[${index}][menu_item_id]`;
                input1.value = item.id;
                form.appendChild(input1);

                let input2 = document.createElement('input');
                input2.type = 'hidden';
                input2.name = `items[${index}][quantity]`;
                input2.value = item.qty;
                form.appendChild(input2);
            });
            return true;
        }
    </script>
</x-app-layout>
