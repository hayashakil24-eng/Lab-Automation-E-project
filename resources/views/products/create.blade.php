@extends('layouts.app')

@section('content')


<div class="product-container">
    <h2 class="page-title">Add Product</h2>

    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif
    <!-- In your create.blade.php and edit.blade.php -->
@push('styles')
<link rel="stylesheet" href="{{ asset('css/productform.css') }}">
@endpush


    <form class="product-form" action="{{ route('products.store') }}" method="POST">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label>Product Code:</label>
                <input type="text" name="product_code" required>
            </div>
            <div class="form-group">
                <label>Revise No:</label>
                <input type="number" name="revise_no" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Manufacturing No:</label>
                <input type="number" name="manufacturing_no" required>
            </div>
            <div class="form-group">
                <label>Product Type:</label>
            <select name="product_type" required>
    <option value="">-- Select Product Type --</option>
    <option value="Switch Gear">Switch Gear</option>
    <option value="Fuse">Fuse</option>
    <option value="Capacitor">Capacitor</option>
    <option value="Resistor">Resistor</option>
    <option value="Circuit Breaker">Circuit Breaker</option>
    <option value="Transformer">Transformer</option>
</select>

            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Product Name:</label>
                <input type="text" name="product_name" required>
            </div>
            <div class="form-group">
                <label>Manufacture Date:</label>
                <input type="date" name="manufacture_date" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">Add Product</button>
            <a href="{{ route('products.index') }}" class="btn-back">Back to Products</a>
        </div>
    </form>
</div>
@endsection
