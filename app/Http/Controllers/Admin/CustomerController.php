<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::query()->latest()->get();

        return view('admin.customers.index', compact('customers'));
    }

    public function destroy($id)
    {
        Customer::destroy($id);

        return back()->with('success', 'Customer deleted successfully');
    }
}
