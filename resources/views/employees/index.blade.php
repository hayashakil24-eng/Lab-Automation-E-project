@extends('layouts.app')

@section('title','Employees List')

@section('content')
<div class="product-container">
    <h2 class="page-title">Employees List</h2>

    @if(session('success'))
        <p style="color:green; text-align:center; font-weight:bold;">
            {{ session('success') }}
        </p>
    @endif

    <div class="table-responsive">
        <table class="product-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Department Name</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                @foreach($employees as $employee)
                <tr>
                    <td>{{ $employee->id }}</td>
                    <td>{{ $employee->name }}</td>
                    <td>{{ $employee->email }}</td>
                    <td>{{ $employee->role }}</td>
                   <td>{{ $employee->department_name }}</td>

                    <td style="text-align:center;">
                        <a href="{{ route('employees.edit',$employee->id) }}" class="btn-edit">Edit</a>
                    </td>
                    <td style="text-align:center;">
                        <form action="{{ route('employees.destroy',$employee->id) }}" method="POST">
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

    <a href="{{ route('employees.create') }}" class="btn-submit" style="display:block; width:200px; margin:20px auto;">Add Employee</a>
</div>
@endsection
