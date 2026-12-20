<!DOCTYPE html>
<html>
<head>
    <title>Invoice {{ $invoice->invoice_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="max-w-md mx-auto bg-white p-6 mt-8 shadow-lg rounded">
        <h2 class="text-2xl font-bold text-center">RESTAURANT BILL</h2>
        <hr class="my-3">

        <div class="text-sm mb-4 space-y-1">
            <p><strong>Invoice:</strong> {{ $invoice->invoice_number }}</p>
            <p><strong>Date:</strong> {{ $invoice->created_at->format('d M Y, H:i') }}</p>
            <p><strong>Customer:</strong> {{ $invoice->customer_name ?? 'Walk-in' }}</p>
            <p><strong>Order Type:</strong> {{ ucfirst(str_replace('_', ' ', $invoice->order_type)) }}</p>
        </div>

        <table class="w-full text-sm border-collapse">
            <thead>
                <tr class="border-b">
                    <th class="text-left py-1">Item</th>
                    <th class="text-center py-1">Qty</th>
                    <th class="text-right py-1">Price</th>
                    <th class="text-right py-1">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->items as $item)
                    <tr class="border-b">
                        <td class="py-1">{{ $item->item_name }}</td>
                        <td class="text-center py-1">{{ $item->quantity }}</td>
                        <td class="text-right py-1">{{ number_format($item->unit_price, 2) }}</td>
                        <td class="text-right py-1">{{ number_format($item->amount, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 text-sm space-y-1">
            <div class="flex justify-between">
                <span>Subtotal</span>
                <span>₹{{ number_format($invoice->subtotal, 2) }}</span>
            </div>
            <div class="flex justify-between">
                <span>Discount</span>
                <span>-₹{{ number_format($invoice->discount, 2) }}</span>
            </div>
            <div class="flex justify-between">
                <span>Tax (5%)</span>
                <span>₹{{ number_format($invoice->tax, 2) }}</span>
            </div>
            <div class="flex justify-between text-lg font-bold border-t pt-2">
                <span>Final Payable</span>
                <span>₹{{ number_format($invoice->total, 2) }}</span>
            </div>
        </div>

        <p class="mt-4 text-sm"><strong>Payment Mode:</strong> {{ strtoupper($invoice->payment_mode) }}</p>

        <div class="mt-6 text-center print:hidden">
            <button onclick="window.print()" class="bg-blue-600 hover:bg-blue-700 text-white py-2 px-6 rounded">
                Print Invoice
            </button>
        </div>
    </div>
</body>
</html>
