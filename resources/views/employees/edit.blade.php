@extends('layouts.dashboard')

@section('content')

 <header class="mb-3">
    <a href="#" class="burger-btn d-block d-xl-none">
        <i class="bi bi-justify fs-3"></i>
    </a>
</header>

<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Employees</h3>
                <p class="text-subtitle text-muted">Handle Employee Data</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Employee</li>
                        <li class="breadcrumb-item active" aria-current="page">Edit</li>

                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    Edit Employee
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('employees.update', $employee->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                        <div class="mb-3">
                            <label for="" class="from-label">Fullname</label>
                            <input type="text" class="form-control" name="fullname" value="{{ old('fullname', $employee->fullname) }}" required>
                            @error('fullname')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="" class="from-label">Email</label>
                            <input type="email" class="form-control" name="email" value="{{ old('email', $employee->email) }}" required>
                            @error('email')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="from-label">Phone Number</label>
                            <input type="text" class="form-control" name="phone_number" value="{{ old('phone_number', $employee->phone_number) }}" required>
                            @error('phone_number')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="from-label">Addres</label>
                            <textarea name="addres" id="addres" class="form-control @error('addres') is-valid @enderror"> {{ old('addres', $employee->addres) }}</textarea>
                            @error('addres')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="from-label">Birth Date</label>
                            <input type="date" class="form-control date" name="birth_date" id="birth_date" value="{{ old('birth_date', $employee->birth_date) }}" required>
                            @error('birth_date')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="from-label">Hire Date</label>
                            <input type="date" class="form-control date" name="hire_date" id="hire_date" value="{{ old('hire_date', $employee->hire_date) }}" required>
                            @error('hire_date')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="from-label">Department</label>
                            <select class="form-control @error('departement_id') is-valid @enderror" name="departement_id"required>
                                <option value="">select</option>
                                @foreach ($departements as $departement )
                                <option value="{{ $departement->id }}" {{ $employee->departement_id == $departement->id ? 'selected' : '' }}>{{ $departement->name }}</option>
                                @endforeach
                            </select>
                            @error('departement_id')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="from-label">Role</label>
                            <select class="form-control @error('role_id') is-valid @enderror" name="role_id" required>
                                <option value="">select</option>
                                @foreach ($roles as $role )
                                <option value="{{ $role->id }}" {{ $employee->role_id == $role->id ? 'selected' : '' }}>{{ $role->title }}</option>
                                @endforeach
                            </select>
                            @error('role_id')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                         <div class="mb-3">
                            <label for="" class="from-label">Status</label>
                            <select class="form-control @error('status') is-valid @enderror" name="status" id="status" required>
                                <option value="active" {{ $employee->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $employee->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                            @error('status')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="from-label">Sallary</label>
                            <input type="number" class="form-control @error('sallary') is-valid @enderror" name="sallary" id="sallary" value="{{ old('sallary', $employee->sallary) }}" required>
                            @error('sallary')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Update Employee</button>
                        <a href="{{ route('employees.index') }}" class="btn btn-secondary">Back to List</a>

                </form>
            </div>
        </div>

    </section>
</div>

@endsection
