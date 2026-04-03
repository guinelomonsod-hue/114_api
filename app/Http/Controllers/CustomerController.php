<?php

namespace App\Http\Controllers;

use App\Models\CustomerModel;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public static function index()
    {
        $customers = CustomerModel::get();
        return view('pages.customers.index')->with(['customers' => $customers]);
    }

    public static function store(Request $request)
    {
        try {
            //code...
        } catch (\Throwable $th) {
            //throw $th;
        }
        $request->validate([
            'inp_fn' => 'required|string|max:255',
            'inp_ln' => 'required|string|max:255',
            'inp_email' => 'required|email|unique:t_customer,cus_email',
            'inp_phone' => 'nullable|string|max:20',
            'inp_region' => 'required|string|max:255',
            'inp_province' => 'required|string|max:255',
            'inp_citymun' => 'required|string|max:255',
            'inp_brgy' => 'required|string|max:255',
            'inp_postal' => 'required|string|max:20',
        ]);

        CustomerModel::create([
            'cus_first_name' => $request->inp_fn,
            'cus_last_name' => $request->inp_ln,
            'cus_email' => $request->inp_email,
            'cus_phone_number' => $request->inp_phone,
            'cus_region' => $request->inp_region,
            'cus_province' => $request->inp_province,
            'cus_citymun' => $request->inp_citymun,
            'cus_brgy' => $request->inp_brgy,
            'cus_postal_code' => $request->inp_postal,
        ]);

        return redirect()->back()->with('success', 'Customer added successfully!');
    }
}
