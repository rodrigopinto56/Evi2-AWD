<?php

namespace App\Http\Controllers;

use App\Models\Order;

class DashboardController extends Controller
{
 
    public function index()
    {
        $stats = [
            'ordered'    => Order::where('status', 'ORDERED')->count(),
            'in_process' => Order::where('status', 'IN_PROCESS')->count(),
            'in_route'   => Order::where('status', 'IN_ROUTE')->count(),
            'delivered'  => Order::where('status', 'DELIVERED')->count(),
        ];

        return view('dashboard', compact('stats'));
    }
}
