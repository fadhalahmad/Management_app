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
                <h3>Leave Requests</h3>
                <p class="text-subtitle text-muted">A sortable, searchable, paginated table without dependencies thanks to simple-datatables.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Leave Requests</li>
                        <li class="breadcrumb-item active" aria-current="page">Index</li>

                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    Data Leave Requests
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex">
                    <a href="{{ route('leave-requests.create') }}" class="btn btn-primary mb-3 ms-auto">New Leave Request</a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>Employee</th>
                            <th>Leave Type</th>
                            <th>Start Date</th>
                            <th>End Date</th>
                            <th>Status</th>
                            @if(session('role') == 'HR')
                                <th>Action</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($leave_requests as $leave_request)
                        <tr>
                            <td>{{ $leave_request->employee->fullname }}</td>
                            <td>{{ $leave_request->leave_type }}</td>
                            <td>{{ $leave_request->start_date }}</td>
                            <td>{{ $leave_request->end_date }}</td>
                            <td>
                                @if ($leave_request->status == 'pending')
                                    <span class="badge bg-warning">{{ $leave_request->status }}</span>
                                @elseif ($leave_request->status == 'reject')
                                    <span class="badge bg-danger">{{ $leave_request->status }}</span>
                                @else
                                    <span class="badge bg-success">{{ $leave_request->status }}</span>
                                @endif
                            </td>
                            <td>
                                @if(session('role') == 'HR')
                                    @if ( $leave_request->status == 'pending' || $leave_request->status == 'reject')
                                        <a href="{{ route('leave-requests.confirm', $leave_request->id) }}" class="btn btn-sm btn-success ">Confirm</a>
                                    @else
                                        <a href="{{ route('leave-requests.reject', $leave_request->id) }}" class="btn btn-sm btn-secondary ">Reject</a>
                                    @endif

                                    <a href="{{ route('leave-requests.edit', $leave_request->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('leave-requests.destroy', $leave_request->id) }}" method="POST" style="display:inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

    </section>
</div>

@endsection

