@extends('layouts.app')

@section('title','Add Testing')

@section('content')

<div class="product-container">
    <h2 class="page-title">Add Testing Record</h2>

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

    <form class="product-form" action="{{ route('testings.store') }}" method="POST">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label>Product</label>
                <select name="product_id" required>
                    <option value="">-- Select Product --</option>
                    @foreach($products as $product)
                        <option value="{{ $product->product_id }}">
                            {{ $product->product_name }} ({{ $product->product_id }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label>Testing Code:</label>
                <input type="text" name="testing_code" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Testing Type:</label>
                <input type="text" name="testing_type" required>
            </div>
            <div class="form-group">
                <label>Testing Date:</label>
                <input type="date" name="testing_date" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Tested By:</label>
                <input type="text" name="tested_by" required>
            </div>
         <div class="form-group">
    <label>Result:</label>
    <select name="result" required>
        <option value="">-- Select Result --</option>
        <option value="Pass">Pass</option>
        <option value="Fail">Fail</option>
        <option value="Pending">Pending</option>
    </select>
</div>

        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Status:</label>
                <input type="text" name="status" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">Save Testing</button>
            <a href="{{ route('testings.index') }}" class="btn-back">Back to Testings</a>
        </div>
    </form>
</div>

@endsection
