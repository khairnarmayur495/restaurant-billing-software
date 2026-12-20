<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-gray-800 leading-tight">
            {{ __('Restaurant Billing Dashboard') }}
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

        {{-- 3 Stats Cards --}}
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-bottom: 32px;">
            <div class="bg-white shadow-sm rounded-xl p-6" style="border-left: 4px solid #3B82F6;">
                <div style="font-size: 13px; color: #6B7280; font-weight: 500;">Today's Bills</div>
                <div style="font-size: 30px; font-weight: 800; color: #1F2937; margin-top: 8px;">{{ $todayBills ?? 0 }}</div>
                <div style="font-size: 12px; color: #9CA3AF; margin-top: 6px;">Bills created today</div>
            </div>

            <div class="bg-white shadow-sm rounded-xl p-6" style="border-left: 4px solid #10B981;">
                <div style="font-size: 13px; color: #6B7280; font-weight: 500;">Today's Revenue</div>
                <div style="font-size: 30px; font-weight: 800; color: #1F2937; margin-top: 8px;">₹{{ number_format($todayRevenue ?? 0, 2) }}</div>
                <div style="font-size: 12px; color: #9CA3AF; margin-top: 6px;">Total collection today</div>
            </div>

            <div class="bg-white shadow-sm rounded-xl p-6" style="border-left: 4px solid #8B5CF6;">
                <div style="font-size: 13px; color: #6B7280; font-weight: 500;">Active Menu Items</div>
                <div style="font-size: 30px; font-weight: 800; color: #1F2937; margin-top: 8px;">{{ $totalMenuItems ?? 0 }}</div>
                <div style="font-size: 12px; color: #9CA3AF; margin-top: 6px;">Available for billing</div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="bg-white shadow-sm rounded-xl p-8" style="margin-bottom: 32px;">
            <h3 style="font-size: 18px; font-weight: 700; color: #1F2937; margin-bottom: 24px;">Quick Actions</h3>

            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px;">
                <a href="{{ route('billing.create') }}"
                   style="display: block; padding: 24px; background: #EFF6FF; border: 1px solid #BFDBFE; border-radius: 12px; text-align: center; text-decoration: none;">
                    <div style="font-size: 18px; font-weight: 700; color: #1D4ED8;">+ New Bill (POS)</div>
                    <div style="font-size: 13px; color: #4B5563; margin-top: 8px;">Create a new customer bill</div>
                </a>

                <a href="{{ route('menu.index') }}"
                   style="display: block; padding: 24px; background: #ECFDF5; border: 1px solid #A7F3D0; border-radius: 12px; text-align: center; text-decoration: none;">
                    <div style="font-size: 18px; font-weight: 700; color: #047857;">Menu Management</div>
                    <div style="font-size: 13px; color: #4B5563; margin-top: 8px;">Add, edit or deactivate items</div>
                </a>

                <a href="{{ route('invoices.index') }}"
                   style="display: block; padding: 24px; background: #F5F3FF; border: 1px solid #DDD6FE; border-radius: 12px; text-align: center; text-decoration: none;">
                    <div style="font-size: 18px; font-weight: 700; color: #6D28D9;">Bill History</div>
                    <div style="font-size: 13px; color: #4B5563; margin-top: 8px;">View & print previous bills</div>
                </a>
            </div>
        </div>

        {{-- Recent Bills --}}
        <div class="bg-white shadow-sm rounded-xl p-8">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h3 style="font-size: 18px; font-weight: 700; color: #1F2937;">Recent Bills</h3>
                <a href="{{ route('invoices.index') }}" style="font-size: 14px; color: #2563EB; font-weight: 600; text-decoration: none;">View All →</a>
            </div>

            <div style="overflow-x: auto;">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr style="background: #F9FAFB; border-bottom: 2px solid #E5E7EB;">
                            <th style="padding: 14px 16px; font-size: 11px; text-transform: uppercase; color: #6B7280; font-weight: 700;">Invoice No.</th>
                            <th style="padding: 14px 16px; font-size: 11px; text-transform: uppercase; color: #6B7280; font-weight: 700;">Customer</th>
                            <th style="padding: 14px 16px; font-size: 11px; text-transform: uppercase; color: #6B7280; font-weight: 700;">Date</th>
                            <th style="padding: 14px 16px; font-size: 11px; text-transform: uppercase; color: #6B7280; font-weight: 700; text-align: right;">Amount (₹)</th>
                            <th style="padding: 14px 16px; font-size: 11px; text-transform: uppercase; color: #6B7280; font-weight: 700; text-align: center;">Payment</th>
                            <th style="padding: 14px 16px; font-size: 11px; text-transform: uppercase; color: #6B7280; font-weight: 700; text-align: right;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recentInvoices ?? [] as $invoice)
                            <tr style="border-bottom: 1px solid #F3F4F6;">
                                <td style="padding: 14px 16px; font-family: monospace; font-weight: 700; color: #1F2937;">{{ $invoice->invoice_number }}</td>
                                <td style="padding: 14px 16px; color: #1F2937;">{{ $invoice->customer_name ?? 'Walk-in Customer' }}</td>
                                <td style="padding: 14px 16px; color: #6B7280;">{{ $invoice->created_at->format('d M Y, h:i A') }}</td>
                                <td style="padding: 14px 16px; text-align: right; font-weight: 800; color: #1F2937;">₹{{ number_format($invoice->total, 2) }}</td>
                                <td style="padding: 14px 16px; text-align: center;">
                                    <span style="padding: 4px 10px; font-size: 11px; font-weight: 700; background: #DCFCE7; color: #15803D; border-radius: 999px; text-transform: uppercase;">{{ $invoice->payment_mode }}</span>
                                </td>
                                <td style="padding: 14px 16px; text-align: right;">
                                    <a href="{{ route('invoices.print', $invoice) }}" target="_blank"
                                       style="display: inline-block; padding: 6px 14px; background: #F3F4F6; color: #374151; font-size: 12px; font-weight: 600; border-radius: 8px; text-decoration: none;">
                                        Print
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="padding: 32px; text-align: center; color: #6B7280;">No bills yet. Create your first bill from POS.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-app-layout>
