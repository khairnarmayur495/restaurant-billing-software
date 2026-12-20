<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Bill History
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('menu.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-sm text-gray-700 hover:bg-gray-50 transition shadow-sm">
                    Menu Management
                </a>
                <a href="{{ route('billing.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-blue-700 transition shadow-sm">
                    + New Bill (POS)
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
        {{-- Summary Cards --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white shadow-sm rounded-xl p-6 border-l-4 border-blue-500">
                <div class="text-sm text-gray-500 font-medium">Total Bills</div>
                <div class="text-3xl font-bold text-gray-800 mt-1">{{ $invoices->total() }}</div>
            </div>
            <div class="bg-white shadow-sm rounded-xl p-6 border-l-4 border-green-500">
                <div class="text-sm text-gray-500 font-medium">Total Revenue</div>
                <div class="text-3xl font-bold text-gray-800 mt-1">₹{{ number_format($invoices->sum('total'), 2) }}</div>
            </div>
            <div class="bg-white shadow-sm rounded-xl p-6 border-l-4 border-purple-500">
                <div class="text-sm text-gray-500 font-medium">Showing</div>
                <div class="text-3xl font-bold text-gray-800 mt-1">{{ $invoices->count() }} bills</div>
            </div>
        </div>

        {{-- Table --}}
        <div class="bg-white shadow-sm rounded-xl p-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-2 border-gray-200 bg-gray-50 text-xs uppercase text-gray-600">
                            <th class="py-4 px-4 font-semibold">Invoice No.</th>
                            <th class="py-4 px-4 font-semibold">Date & Time</th>
                            <th class="py-4 px-4 font-semibold">Customer</th>
                            <th class="py-4 px-4 font-semibold">Order Type</th>
                            <th class="py-4 px-4 font-semibold text-right">Amount (₹)</th>
                            <th class="py-4 px-4 font-semibold text-center">Payment</th>
                            <th class="py-4 px-4 font-semibold text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse ($invoices as $invoice)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-4 font-mono font-semibold text-gray-800">{{ $invoice->invoice_number }}</td>
                                <td class="py-4 px-4 text-gray-600">
                                    {{ $invoice->created_at->format('d M Y') }}
                                    <span class="text-xs text-gray-400 block">{{ $invoice->created_at->format('h:i A') }}</span>
                                </td>
                                <td class="py-4 px-4 text-gray-800">{{ $invoice->customer_name ?? 'Walk-in Customer' }}</td>
                                <td class="py-4 px-4">
                                    @if ($invoice->order_type === 'dine_in')
                                        <span class="px-3 py-1 text-xs font-semibold bg-indigo-50 text-indigo-700 rounded-full">Dine-In</span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-semibold bg-amber-50 text-amber-700 rounded-full">Takeaway</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right font-bold text-gray-800">₹{{ number_format($invoice->total, 2) }}</td>
                                <td class="py-4 px-4 text-center">
                                    @php
                                        $badge = match($invoice->payment_mode) {
                                            'cash' => 'bg-green-100 text-green-700',
                                            'upi'  => 'bg-blue-100 text-blue-700',
                                            'card' => 'bg-purple-100 text-purple-700',
                                            default => 'bg-gray-100 text-gray-700',
                                        };
                                    @endphp
                                    <span class="px-2.5 py-1 text-xs font-semibold rounded uppercase {{ $badge }}">
                                        {{ $invoice->payment_mode }}
                                    </span>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <a href="{{ route('invoices.print', $invoice) }}" target="_blank"
                                       class="inline-flex items-center px-3 py-1.5 bg-gray-100 hover:bg-blue-600 hover:text-white text-gray-700 text-xs font-medium rounded-lg transition">
                                        View / Print
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-gray-500 text-lg">
                                    <div class="mb-2">No bills saved yet.</div>
                                    <a href="{{ route('billing.create') }}" class="text-blue-600 hover:underline font-medium">Create your first bill →</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-6">
                {{ $invoices->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
