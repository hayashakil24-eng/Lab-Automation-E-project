<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Testing;
use App\Models\ProductModel; // For dropdown list of products

class TestingController extends Controller
{
public function index(Request $request)
{
    // Base query
    $query = Testing::with('product');

    // ✅ Search filters
    if ($request->filled('testing_code')) {
        $query->where('testing_code', 'like', '%' . $request->testing_code . '%');
    }

    // ← Yahan replace karo
    if ($request->filled('testing_type')) {
        $query->where('testing_type', 'like', '%' . $request->testing_type . '%');
    }

    if ($request->filled('status')) {
        $query->where('status', 'like', '%' . $request->status . '%');
    }
    // ↑ Yahan tak

    if ($request->filled('product_name')) {
        $query->whereHas('product', function ($q) use ($request) {
            $q->where('product_name', 'like', '%' . $request->product_name . '%');
        });
    }

    if ($request->filled('testing_date')) {
        $query->whereDate('testing_date', $request->testing_date);
    }

    $testings = $query->get();

    return view('testings.index', compact('testings'));
}


    public function create()
    {
        // Get all products for dropdown
        $products = ProductModel::all();
        return view('testings.create', compact('products'));
    }

 public function store(Request $request)
{
    $request->validate([
        'product_id' => 'required',
        'testing_code' => 'required',
        'testing_type' => 'required',
        'testing_date' => 'required|date',
        'tested_by' => 'required',
        'result' => 'required',
        'status' => 'required',
    ]);

    $testing = new Testing();
    $testing->testing_id = 'TST' . str_pad(mt_rand(1, 999999999), 9, '0', STR_PAD_LEFT);
    $testing->product_id = $request->product_id;
    $testing->testing_code = $request->testing_code;
    $testing->testing_type = $request->testing_type;
    $testing->testing_date = $request->testing_date;
    $testing->tested_by = $request->tested_by;
    $testing->result = $request->result;
    $testing->status = $request->status;
    $testing->save();

    return redirect()->route('testings.index')->with('success', 'Testing record added successfully.');
}

    public function edit($id)
    {
        $testing = Testing::findOrFail($id);
        $products = ProductModel::all();
        return view('testings.edit', compact('testing', 'products'));
    }

    public function update(Request $request, $id)
    {
        $testing = Testing::findOrFail($id);

        $request->validate([
            'product_id'    => 'required|exists:products,product_id',
            'testing_code'  => 'required|string|max:255|unique:testings,testing_code,' . $testing->testing_id . ',testing_id',
            'testing_type'  => 'required|string|max:255',
            'testing_date'  => 'required|date',
            'tested_by'     => 'required|string|max:255',
            'result'        => 'required|string|max:255',
            'status'        => 'required|string|max:255',
        ]);

        $testing->update([
            'product_id'    => $request->product_id,
            'testing_code'  => $request->testing_code,
            'testing_type'  => $request->testing_type,
            'testing_date'  => $request->testing_date,
            'tested_by'     => $request->tested_by,
            'result'        => $request->result,
            'status'        => $request->status,
        ]);

        return redirect()->route('testings.index')->with('success', 'Testing record updated successfully.');
    }

    public function destroy($id)
    {
        $testing = Testing::findOrFail($id);
        $testing->delete();

        return redirect()->route('testings.index')->with('success', 'Testing record deleted successfully.');
    }
}

