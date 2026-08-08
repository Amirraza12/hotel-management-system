<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = DB::table('customers')->orderBy('id', 'DESC')->get();
        return view('customersView', compact('customers'));
    }

    public function getData()
    {
        $customers = DB::table('customers')->orderBy('id', 'DESC')->get();
        return response()->json(['status' => true, 'data' => $customers]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'phone'         => 'required|string|max:20|unique:customers,phone',
            'email'         => 'nullable|email|max:255',
            'cnic_passport' => 'nullable|string|max:50',
            'address'       => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        DB::table('customers')->insert([
            'name'          => $request->name,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'cnic_passport' => $request->cnic_passport,
            'address'       => $request->address,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);

        return response()->json(['status' => true, 'message' => 'Guest added successfully.']);
    }

    public function edit($id)
    {
        $customer = DB::table('customers')->where('id', $id)->first();

        if (!$customer) {
            return response()->json(['status' => false, 'message' => 'Guest not found.'], 404);
        }

        return response()->json(['status' => true, 'data' => $customer]);
    }

    public function update(Request $request, $id)
    {
        $exists = DB::table('customers')->where('id', $id)->exists();

        if (!$exists) {
            return response()->json(['status' => false, 'message' => 'Guest not found.'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'phone'         => [
                'required', 'string', 'max:20',
                Rule::unique('customers', 'phone')->ignore($id),
            ],
            'email'         => 'nullable|email|max:255',
            'cnic_passport' => 'nullable|string|max:50',
            'address'       => 'nullable|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        DB::table('customers')->where('id', $id)->update([
            'name'          => $request->name,
            'phone'         => $request->phone,
            'email'         => $request->email,
            'cnic_passport' => $request->cnic_passport,
            'address'       => $request->address,
            'updated_at'    => now(),
        ]);

        return response()->json(['status' => true, 'message' => 'Guest updated successfully.']);
    }

    public function destroy($id)
    {
        $exists = DB::table('customers')->where('id', $id)->exists();

        if (!$exists) {
            return response()->json(['status' => false, 'message' => 'Guest not found.'], 404);
        }

        DB::table('customers')->where('id', $id)->delete();

        return response()->json(['status' => true, 'message' => 'Guest deleted successfully.']);
    }
}