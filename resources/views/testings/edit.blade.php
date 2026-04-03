@extends('layouts.app')

@section('title','Edit Testing')

@section('content')
<div class="product-container">
    <h2 class="page-title">Edit Testing Record</h2>

    <form action="{{ route('testings.update',$testing->testing_id) }}" method="POST" class="product-form">
        @csrf
        @method('PUT')

        <label>Product</label>
        <select name="product_id" required>
            @foreach($products as $product)
                <option value="{{ $product->product_id }}" {{ $testing->product_id == $product->product_id ? 'selected' : '' }}>
                    {{ $product->product_name }} ({{ $product->product_id }})
                </option>
            @endforeach
        </select>

        <label>Testing Code</label>
        <input type="text" name="testing_code" value="{{ old('testing_code',$testing->testing_code) }}" required>

        <label>Testing Type</label>
        <input type="text" name="testing_type" value="{{ old('testing_type',$testing->testing_type) }}" required>

        <label>Testing Date</label>
        <input type="date" name="testing_date" value="{{ old('testing_date',$testing->testing_date) }}" required>

        <label>Tested By</label>
        <input type="text" name="tested_by" value="{{ old('tested_by',$testing->tested_by) }}" required>

        <label>Result</label>
        <input type="text" name="result" value="{{ old('result',$testing->result) }}" required>

        <label>Status</label>
        <input type="text" name="status" value="{{ old('status',$testing->status) }}" required>

        <button type="submit" class="btn-submit">Update Testing</button>
    </form>
</div>
@endsection
