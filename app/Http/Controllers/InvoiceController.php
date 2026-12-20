<?php

namespace App\Http\Controllers;

use App\Models\Invoice;

class InvoiceController extends Controller
{
    public function index()
    {
        $invoices = Invoice::latest()->paginate(15);
        return view('invoices.index', compact('invoices'));
    }

    public function print(Invoice $invoice)
    {
        $invoice->load('items');
        return view('invoices.print', compact('invoice'));
    }
}