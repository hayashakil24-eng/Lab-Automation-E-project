@extends('layouts.app')

@section('title','Products List')

@section('content')
<div class="product-container">
    <h2 class="page-title">Products List</h2>

    {{-- Success Message --}}
    @if(session('success'))
        <p style="color:green; text-align:center; font-weight:bold;">
            {{ session('success') }}
        </p>
    @endif

    {{-- 🔎 Search Bar for Product ID / Code --}}
<div class="search-box" style="margin-bottom:20px; text-align:center;">
    <form action="{{ route('products.search') }}" method="GET" class="d-flex justify-content-center">
        <input type="text" name="query" class="form-control" placeholder="Enter Product Code"
               style="max-width: 300px; margin-right:10px;" required>
        <button type="submit" class="btn btn-primary">Check Status</button>
    </form>
</div>


    {{-- Products Table --}}
    <div class="table-responsive">
        <table class="product-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Code</th>
                    <th>Revise No</th>
                    <th>Manufacturing No</th>
                    <th>Name</th>
                    <th>Type</th>
                    <th>Manufacture Date</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                @foreach($products as $product)
                <tr>
                    <td>{{ $product->product_id }}</td>
                    <td>{{ $product->product_code }}</td>
                    <td>{{ $product->revise_no }}</td>
                    <td>{{ $product->manufacturing_no }}</td>
                    <td>{{ $product->product_name }}</td>
                    <td>{{ $product->product_type }}</td>
                    <td>{{ $product->manufacture_date }}</td>
                    <td style="text-align:center;">
                        <a href="{{ route('products.edit',$product->product_id) }}" class="btn-edit">Edit</a>
                    </td>
                    <td style="text-align:center;">
                        <form action="{{ route('products.destroy',$product->product_id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Are you sure?')" class="btn-delete">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    {{-- Add Product Button --}}
    <a href="{{ route('products.create') }}" class="btn-submit" style="display:block; width:200px; margin:20px auto;">Add Product</a>
</div>
@endsection
