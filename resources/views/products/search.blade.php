@extends('layouts.app')

@section('title', 'Search Products')

@section('content')
<div class="container">
    <h2 class="page-title">Search Results</h2>

    <form action="{{ route('products.search') }}" method="GET" class="mb-4">
        <input type="text" name="query" value="{{ $query ?? '' }}" placeholder="Enter Product Code " required>
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    @if(isset($products) && $products->count() > 0)
        <div class="table-responsive">
            <table class="product-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Code</th>
                        <th>Name</th>
                        <th>Type</th>
                        <th>Manufacture Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $product)
                        <tr>
                            <td>{{ $product->product_id }}</td>
                            <td>{{ $product->product_code }}</td>
                            <td>{{ $product->product_name }}</td>
                            <td>{{ $product->product_type }}</td>
                            <td>{{ $product->manufacture_date }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>No records found for "<strong>{{ $query ?? '' }}</strong>".</p>
    @endif
</div>
@endsection
