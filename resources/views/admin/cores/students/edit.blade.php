<title>
    Edit Students
</title>
@extends('admin.admin')
@section('content')
<h1 class="mt-4">Edit Student</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ url('cores/students') }}">Students</a></li>
                            <li class="breadcrumb-item active">Edit Student</li>
                        </ol>
                        <div class="card mb-4">  
                            <div class="card-header">
                                <i class="fas fa-edit me-1"></i>
                                Edit Student Form
                                <a href="{{ url('cores/students') }}" class="btn btn-secondary btn-sm float-end">Back to Students List</a>
                            </div>
                            <div class="card-body">
                                <form action="{{ url('cores/students/'.$students->id) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="mb-3">
                                        <label for="student_id" class="form-label">Student ID</label>
                                        <input type="number" class="form-control" id="student_id" name="student_id" value="{{ $students->student_id }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="first_name" class="form-label">First Name</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" value="{{ $students->first_name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="last_name" class="form-label">Last Name</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" value="{{ $students->last_name }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" class="form-control" id="email" name="email" value="{{ $students->email }}" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="date_of_birth" class="form-label">Date of Birth</label>
                                        <input type="date" class="form-control" id="date_of_birth" name="date_of_birth" value="{{ $students->date_of_birth }}">
                                    </div>
                                    <button type="submit" class="btn btn-primary">Update Student</button>
                                </form>
                            </div>
@endsection