@extends('layouts.app')

@section('title','Edit Product')

@section('content')
<div class="product-container">
    <h2 class="page-title">Edit Product</h2>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
@push('styles')
<link rel="stylesheet" href="{{ asset('css/productform.css') }}">
@endpush

    <form class="product-form" action="{{ route('products.update',$product->product_id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label>Product Code</label>
                <input type="text" name="product_code" value="{{ $product->product_code }}" required>
            </div>
            <div class="form-group">
                <label>Revise No</label>
                <input type="number" name="revise_no" value="{{ $product->revise_no }}" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Manufacturing No</label>
                <input type="number" name="manufacturing_no" value="{{ $product->manufacturing_no }}" required>
            </div>
            <div class="form-group">
                <label>Product Type</label>
                <select name="product_type" required>
                    <option value="">--Select Type--</option>
                    @foreach($types as $type)
                        <option value="{{ $type }}" @if($product->product_type==$type) selected @endif>{{ $type }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Product Name</label>
                <input type="text" name="product_name" value="{{ $product->product_name }}" required>
            </div>
            <div class="form-group">
                <label>Manufacture Date</label>
                <input type="date" name="manufacture_date" value="{{ $product->manufacture_date }}" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">Update Product</button>
            <a href="{{ route('products.index') }}" class="btn-back">Back</a>
        </div>
    </form>
</div>
@endsection
