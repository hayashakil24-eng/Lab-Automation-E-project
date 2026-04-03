@extends('layouts.app')

@section('title','Edit Employee')

@section('content')
<div class="product-container">
    <h2 class="page-title">Edit Employee</h2>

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

    <form class="product-form" action="{{ route('employees.update',$employee->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" value="{{ $employee->name }}" required>
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="{{ $employee->email }}" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Role</label>
                <input type="text" name="role" value="{{ $employee->role }}" required>
            </div>
          <div class="form-group">
    <label>Department Name</label>
    <input type="text" name="department_name" value="{{ $employee->department_name ?? old('department_name') }}">
</div>


        <div class="form-actions">
            <button type="submit" class="btn-submit">Update Employee</button>
            <a href="{{ route('employees.index') }}" class="btn-back">Back</a>
        </div>
    </form>
</div>
@endsection
