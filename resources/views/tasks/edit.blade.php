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
                <h3>Tasks</h3>
                <p class="text-subtitle text-muted">A sortable, searchable, paginated table without dependencies thanks to simple-datatables.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Task</li>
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
                    Create Tasks
                </h5>
            </div>
            <div class="card-body">

                @if (session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <form action="{{ route('tasks.update', $task->id)}}" method="POST">
                    @csrf
                    @method('PUT')
                        <div class="mb-3">
                            <label for="" class="from-label">Title</label>
                            <input type="text" class="form-control" value="{{ old('title', $task->title )}}" name="title" required>
                            @error('title')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="from-label">Employee</label>
                            <select class="form-control @error('assigned_to') is-valid @enderror" name="assigned_to" required>
                                <option value="">select</option>
                                @foreach ($employees as $employee )
                                    <option value="{{ $employee->id }}" @if ( old('assigned_to', $task->assigned_to) == $employee->id) selected @endif>{{ $employee->fullname }}</option>
                                @endforeach
                            </select>
                            @error('assigned_to')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="mb-3">
                            <label for="" class="from-label">Due Date</label>
                            <input type="date" class="form-control date @error('due_date') is-valid @enderror" value="{{ @old('due_date', $task->due_date) }}" name="due_date" required>
                            @error('due_date')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="from-label">Status</label>
                            <select class="form-control @error('status') is-valid @enderror" name="status" id="status" required>
                                <option value="pending" @if (old('status', $task->status) == 'pending') selected  @endif>Pending</option>
                                <option value="on progres" @if (old('status', $task->status) == 'pending') selected  @endif>On Progres</option>
                            </select>
                            @error('status')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="" class="from-label">Description</label>
                        <textarea name="description" id="description" class="form-control @error('description') is-valid @enderror">{{ old('description', $task->description) }}</textarea>
                            @error('Description')
                                <div class="invalid-feadback">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Update Task</button>
                        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">Back to List</a>

                </form>
            </div>
        </div>

    </section>
</div>

@endsection
