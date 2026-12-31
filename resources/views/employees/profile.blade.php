@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <h1>My Employee Profile</h1>
    <p><a href="{{ route('employees.documents.index', $employee) }}">Manage My Documents</a></p>
    <p><strong>Name:</strong> {{ auth()->user()->name }}</p>
    <p><strong>Email:</strong> {{ auth()->user()->email }}</p>
    <p><strong>Role:</strong> Employee</p>

    <form method="post" action="{{ route('employees.update', $employee) }}">
        @csrf
        @method('PUT')

        <label>Phone</label>
        <input name="phone" value="{{ old('phone', $employee->phone) }}">

        <label>Department</label>
        <select name="department_id">
            <option value="">Select department</option>
            @foreach ($departments as $department)
                <option value="{{ $department->id }}" @selected((string) old('department_id', $employee->department_id) === (string) $department->id)>
                    {{ $department->name }}
                </option>
            @endforeach
        </select>

        <label>Designation</label>
        <input name="designation" value="{{ old('designation', $employee->designation) }}">
        <button>Update My Profile</button>
    </form>

    <p class="muted">You can view and update only your own employee profile.</p>
@endsection
