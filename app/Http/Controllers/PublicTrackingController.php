<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Order;
use Illuminate\Http\Request;

class PublicTrackingController extends Controller
{
    /** Home page with search form */
    public function index()
    {
        return view('public.home');
    }

    /** Handle tracking search by customer_number + invoice_number */
    public function track(Request $request)
    {
        $request->validate([
            'customer_number' => 'required|string',
            'invoice_number'  => 'required|string',
        ]);

        $customer = Customer::where('customer_number', $request->customer_number)->first();

        if (!$customer) {
            return back()->withErrors(['customer_number' => 'Número de cliente no encontrado.'])
                         ->withInput();
        }

        // withTrashed excluded — archived orders not visible to public
        $order = Order::with(['statusHistories', 'evidences'])
            ->where('customer_id', $customer->id)
            ->where('invoice_number', $request->invoice_number)
            ->first();

        if (!$order) {
            return back()->withErrors(['invoice_number' => 'Número de factura no encontrado para ese cliente.'])
                         ->withInput();
        }

        return view('public.tracking', compact('order', 'customer'));
    }
}
