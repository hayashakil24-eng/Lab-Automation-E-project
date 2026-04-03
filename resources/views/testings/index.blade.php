@extends('layouts.app')

@section('title','Testing Records')

@section('content')
<div class="container mt-4">
    <h2 class="page-title text-primary mb-4 text-center">Testing Records</h2>

    @if(session('success'))
        <div class="alert alert-success text-center fw-bold">
            {{ session('success') }}
        </div>
    @endif

    <!-- ✅ Search Form -->
    <div class="card mb-4 shadow-sm border-0">
        <div class="card-header bg-primary text-white">
            <strong>Search Testing Records</strong>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('testings.index') }}">
                <div class="row g-3">

                    <div class="col-md-3">
                        <input type="text" name="testing_code" class="form-control" 
                               value="{{ request('testing_code') }}" placeholder="Testing Code">
                    </div>

                    <div class="col-md-3">
                        <input type="text" name="testing_type" class="form-control" 
                               value="{{ request('testing_type') }}" placeholder="Testing Type">
                    </div>

                    <div class="col-md-3">
                        <input type="text" name="product_name" class="form-control" 
                               value="{{ request('product_name') }}" placeholder="Product Name">
                    </div>

                    <div class="col-md-3">
                        <input type="date" name="testing_date" class="form-control" 
                               value="{{ request('testing_date') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="result" class="form-select">
                            <option value="">-- Select Result --</option>
                            <option value="Pass" {{ request('result') == 'Pass' ? 'selected' : '' }}>Pass</option>
                            <option value="Fail" {{ request('result') == 'Fail' ? 'selected' : '' }}>Fail</option>
                            <option value="Pending" {{ request('result') == 'Pending' ? 'selected' : '' }}>Pending</option>
                        </select>
                    </div>

                    <div class="col-12 d-flex justify-content-center mt-3">
                        <button type="submit" class="btn btn-primary me-2">🔍 Search</button>
                        <a href="{{ route('testings.index') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <!-- ✅ Responsive Table -->
    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-primary text-center">
                        <tr>
                            <th>Testing ID</th>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Testing Code</th>
                            <th>Testing Type</th>
                            <th>Testing Date</th>
                            <th>Tested By</th>
                            <th>Result</th>
                            <th>Status</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($testings as $testing)
                        <tr>
                            <td>{{ $testing->testing_id }}</td>
                            <td>{{ $testing->product_id }}</td>
                            <td>{{ $testing->product->product_name ?? 'N/A' }}</td>
                            <td>{{ $testing->testing_code }}</td>
                            <td>{{ $testing->testing_type }}</td>
                            <td>{{ $testing->testing_date }}</td>
                            <td>{{ $testing->tested_by }}</td>
                            <td>{{ $testing->result }}</td>
                            <td>{{ $testing->status }}</td>
                            <td class="text-center">
                                <a href="{{ route('testings.edit',$testing->testing_id) }}" class="btn btn-sm btn-warning">Edit</a>
                            </td>
                            <td class="text-center">
                                <form action="{{ route('testings.destroy',$testing->testing_id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Are you sure?')" 
                                            class="btn btn-sm btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="11" class="text-center text-muted">No Testing Records Found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <a href="{{ route('testings.create') }}" class="btn btn-success mt-3" style="display:block; width:200px; margin:20px auto;">Add Testing</a>
</div>
@endsection
