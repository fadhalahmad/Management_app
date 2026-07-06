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
                <h3>departements</h3>
                <p class="text-subtitle text-muted">A sortable, searchable, paginated table without dependencies thanks to simple-datatables.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Departements</li>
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
                    Data Departements
                </h5>
            </div>
            <div class="card-body">
                <div class="d-flex">
                    <a href="{{ route('departements.create') }}" class="btn btn-primary mb-3 ms-auto">New Departement</a>
                </div>

                @if (session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <table class="table table-striped" id="table1">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($departements as $departement)
                        <tr>
                            <td>{{ $departement->name }}</td>
                            <td>{{ $departement->description }}</td>
                            <td>
                                @if ($departement->status == 'inactive')
                                    <span class="text-warning">Inactive</span>
                                @else
                                    <span class="text-success">Active</span>
                                @endif
                            </td>
                            <td>

                                <a href="{{ route('departements.edit', $departement->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                <form action="{{ route('departements.destroy', $departement->id) }}" method="POST" style="display:inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                </form>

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
