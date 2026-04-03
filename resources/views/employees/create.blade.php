@extends('layouts.app')

@section('content')

<div class="product-container">
    <h2 class="page-title">Add Employee</h2>

    {{-- Errors --}}
    @if ($errors->any())
        <ul style="color:red">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    {{-- Custom CSS --}}
    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/productform.css') }}">
    @endpush

    {{-- Form --}}
    <form class="product-form" action="{{ route('employees.store') }}" method="POST">
        @csrf

        <div class="form-row">
            <div class="form-group">
                <label>Full Name:</label>
                <input type="text" name="name" value="{{ old('name') }}" required>
            </div>
            <div class="form-group">
                <label>Email:</label>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" required>
            </div>
            <div class="form-group">
                <label>Role:</label>
                <select name="role" required>
                    <option value="">-- Select Role --</option>
                    <option value="admin" {{ old('role')=='admin' ? 'selected' : '' }}>Admin</option>
                    <option value="manager" {{ old('role')=='manager' ? 'selected' : '' }}>Manager</option>
                    <option value="tester" {{ old('role')=='tester' ? 'selected' : '' }}>Tester</option>
                </select>
            </div>
        </div>

   <div class="form-group">
    <label>Department Name</label>
    <input type="text" name="department_name" value="{{ old('department_name', $employee->department_name ?? '') }}">
</div>


        <div class="form-actions">
            <button type="submit" class="btn-submit">Add Employee</button>
            <a href="{{ route('employees.index') }}" class="btn-back">Back to Employees</a>
        </div>
    </form>
</div>

@endsection
