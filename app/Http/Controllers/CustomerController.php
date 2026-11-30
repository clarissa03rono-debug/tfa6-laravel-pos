<?php

namespace App\Http\Controllers;

use App\Models\Customer;

class CustomerController extends Controller
{
    public function index()
    {
        // Was: a static $customers array (TFA5). Now: records from the database via Eloquent.
        $customers = Customer::all();

        return view('customers.index', compact('customers'));
    }
}
