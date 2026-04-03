<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductModel;

class ProductController extends Controller
{
    // Product types and their codes
    private $typeCodes = [
        'Switch Gear'     => 'SW',
        'Fuse'            => 'FU',
        'Capacitor'       => 'CP',
        'Resistor'        => 'RS',
        'Transformer'     => 'TR',
        'Circuit Breaker' => 'CB',
    ];

    
public function search(Request $request)
{
    $query = $request->input('query');

    $products = ProductModel::where('product_code', 'like', "%$query%")
        ->orWhere('manufacturing_no', 'like', "%$query%")
        ->orWhere('product_name', 'like', "%$query%")
        ->get();

    return view('products.search', compact('products', 'query'));
}

    public function index()
    {
        $products = ProductModel::all();
        return view('products.index', compact('products'));
    }

    public function create()
    {
        $types = array_keys($this->typeCodes); // For dropdown in form
        return view('products.create', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_code'      => 'required|string|max:255',
            'revise_no'         => 'required|integer',
            'manufacturing_no'  => 'required|integer',
            'product_name'      => 'required|string|max:255',
            'product_type'      => 'required|string|max:255',
            'manufacture_date'  => 'required|date',
        ]);

        // Generate custom product_id
        $prefix = 'SRS';
        $typeCode = $this->typeCodes[$request->product_type] ?? 'XX';
        $revise = $request->revise_no;
        $manufacturing = str_pad($request->manufacturing_no, 4, '0', STR_PAD_LEFT);

        $product_id = $prefix . $typeCode . $revise . $manufacturing;

        // Create product
        ProductModel::create([
            'product_id'        => $product_id,
            'product_code'      => $request->product_code,
            'revise_no'         => $request->revise_no,
            'manufacturing_no'  => $request->manufacturing_no,
            'product_name'      => $request->product_name,
            'product_type'      => $request->product_type,
            'manufacture_date'  => $request->manufacture_date,
        ]);

        return redirect()->route('products.index')->with('success', 'Product added successfully.');
    }

    public function edit($id)
    {
        $product = ProductModel::findOrFail($id);
        $types = array_keys($this->typeCodes); // For dropdown
        return view('products.edit', compact('product', 'types'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'product_code'      => 'required|string|max:255',
            'revise_no'         => 'required|integer',
            'manufacturing_no'  => 'required|integer',
            'product_name'      => 'required|string|max:255',
            'product_type'      => 'required|string|max:255',
            'manufacture_date'  => 'required|date',
        ]);

        $product = ProductModel::findOrFail($id);

        // Update product_id in case type/revise/manufacturing changes
        $prefix = 'SRS';
        $typeCode = $this->typeCodes[$request->product_type] ?? 'XX';
        $revise = $request->revise_no;
        $manufacturing = str_pad($request->manufacturing_no, 4, '0', STR_PAD_LEFT);
        $product_id = $prefix . $typeCode . $revise . $manufacturing;

        $product->update([
            'product_id'        => $product_id,
            'product_code'      => $request->product_code,
            'revise_no'         => $request->revise_no,
            'manufacturing_no'  => $request->manufacturing_no,
            'product_name'      => $request->product_name,
            'product_type'      => $request->product_type,
            'manufacture_date'  => $request->manufacture_date,
        ]);

        return redirect()->route('products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy($id)
    {
        $product = ProductModel::findOrFail($id);
        $product->delete();

        return redirect()->route('products.index')->with('success', 'Product deleted successfully.');
    }
}
