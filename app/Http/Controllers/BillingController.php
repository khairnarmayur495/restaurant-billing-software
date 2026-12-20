<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BillingController extends Controller
{
    public function create()
    {
        $items = MenuItem::where('is_available', true)->orderBy('category')->orderBy('name')->get();
        return view('billing.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'nullable|string|max:100',
            'order_type'    => 'required|in:dine_in,takeaway',
            'payment_mode'  => 'required|in:cash,upi,card',
            'discount'      => 'required|numeric|min:0',
            'items'         => 'required|array|min:1',
            'items.*.menu_item_id' => 'required|exists:menu_items,id',
            'items.*.quantity'     => 'required|integer|min:1',
        ]);

        $menuItems = MenuItem::whereIn('id', array_column($request->items, 'menu_item_id'))
                             ->where('is_available', true)
                             ->get()->keyBy('id');

        $subtotal = 0;
        $lineItems = [];

        foreach ($request->items as $row) {
            $menu = $menuItems[$row['menu_item_id']] ?? null;
            if (!$menu) {
                return back()->withErrors(['items' => 'Invalid or unavailable item.']);
            }
            $qty    = (int) $row['quantity'];
            $amount = round($menu->price * $qty, 2);
            $subtotal += $amount;

            $lineItems[] = [
                'menu_item_id' => $menu->id,
                'item_name'    => $menu->name,
                'unit_price'   => $menu->price,
                'quantity'     => $qty,
                'amount'       => $amount,
            ];
        }

        $subtotal = round($subtotal, 2);
        $discount = round($request->discount, 2);

        if ($discount > $subtotal) {
            return back()->withErrors(['discount' => 'Discount cannot exceed subtotal.'])->withInput();
        }

        $taxable = round($subtotal - $discount, 2);
        $tax     = round($taxable * 0.05, 2);
        $total   = round($taxable + $tax, 2);

        $invoice = DB::transaction(function () use ($request, $subtotal, $discount, $tax, $total, $lineItems) {
            $todayCount = Invoice::whereDate('created_at', today())->count();
            $invoiceNumber = 'INV-' . now()->format('Ymd') . '-' . str_pad($todayCount + 1, 4, '0', STR_PAD_LEFT);

            $invoice = Invoice::create([
                'invoice_number' => $invoiceNumber,
                'customer_name'  => $request->customer_name,
                'order_type'     => $request->order_type,
                'subtotal'       => $subtotal,
                'discount'       => $discount,
                'tax'            => $tax,
                'total'          => $total,
                'payment_mode'   => $request->payment_mode,
            ]);

            $invoice->items()->createMany($lineItems);
            return $invoice;
        });

        return redirect()->route('invoices.print', $invoice)->with('success', 'Invoice saved!');
    }
}