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
                <h3>Presences</h3>
                <p class="text-subtitle text-muted">A sortable, searchable, paginated table without dependencies thanks to simple-datatables.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Presences</li>
                        <li class="breadcrumb-item active" aria-current="page">New</li>

                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    Update Presence
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('presences.update', $presence->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                        <div class="mb-3">
                            <label for="" class="from-label">Employee</label>
                            <select name="employee_id" class="form-control" required>
                                <option value="">Select Employee</option>
                                @foreach($employees as $employee)
                                    <option value="{{ $employee->id }}" {{ $presence->employee_id == $employee->id ? 'selected' : '' }}>{{ $employee->fullname }}</option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="from-label">Check In</label>
                            <input type="datetime-local" class="form-control datetime" name="check_in" value="{{ old('check_in', $presence->check_in) }}" required>
                            @error('check_in')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="from-label">Check Out</label>
                            <input type="datetime-local" class="form-control datetime" name="check_out" value="{{ old('check_out', $presence->check_out) }}">
                            @error('check_out')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                         <div class="mb-3">
                            <label for="" class="from-label">Date</label>
                            <input type="date" class="form-control date" name="date" value="{{ old('date', $presence->date) }}">
                            @error('date')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="" class="from-label">Status</label>
                            <select name="status" class="form-control" required>
                                <option value="">Select Status</option>
                                <option value="present" {{ $presence->status == 'present' ? 'selected' : '' }}>Present</option>
                                <option value="absent" {{ $presence->status == 'absent' ? 'selected' : '' }}>Absent</option>
                                <option value="late" {{ $presence->status == 'late' ? 'selected' : '' }}>Late</option>
                                <option value="leave" {{ $presence->status == 'leave' ? 'selected' : '' }}>Leave</option>
                            </select>
                            @error('status')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>


                        <button type="submit" class="btn btn-primary">Update</button>
                        <a href="{{ route('presences.index') }}" class="btn btn-secondary">Back to List</a>

                </form>
            </div>
        </div>

    </section>
</div>

@endsection
