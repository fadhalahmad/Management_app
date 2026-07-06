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
                <h3>Payrolls</h3>
                <p class="text-subtitle text-muted">A sortable, searchable, paginated table without dependencies thanks to simple-datatables.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="/">Dashboard</a></li>
                        <li class="breadcrumb-item" aria-current="page">Detail</li>
                        <li class="breadcrumb-item active" aria-current="page">Show</li>

                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header">
                <h5 class="card-title">
                    Detail
                </h5>
            </div>
            <div class="card-body">
                <div id="print-area">
                    <div class="mb-3 row">
                        <div class="col-md-4">
                            <label for="" class="from-label">Employee</label>
                        </div>
                        <div class="col-md-1">
                            <p>:</p>
                        </div>
                        <div class="col-md-7">
                            <p>{{ $payroll->employee->fullname }}</p>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-md-4">
                            <label for="" class="from-label">Salary</label>
                        </div>
                        <div class="col-md-1">
                            <p>:</p>
                        </div>
                        <div class="col-md-7">
                            <p>{{ number_format($payroll->salary, 2) }}</p>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-md-4">
                            <label for="" class="from-label">Bonus</label>
                        </div>
                        <div class="col-md-1">
                            <p>:</p>
                        </div>
                        <div class="col-md-7">
                            <p>{{ number_format($payroll->bonuses, 2) }}</p>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-md-4">
                            <label for="" class="from-label">Deductions</label>
                        </div>
                        <div class="col-md-1">
                            <p>:</p>
                        </div>
                        <div class="col-md-7">
                            <p>{{ number_format($payroll->deductions, 2) }}</p>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-md-4">
                            <label for="" class="from-label">Net Salary</label>
                        </div>
                        <div class="col-md-1">
                            <p>:</p>
                        </div>
                        <div class="col-md-7">
                            <p>{{ number_format($payroll->net_salary, 2) }}</p>
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <div class="col-md-4">
                            <label for="" class="from-label">Pay Date</label>
                        </div>
                        <div class="col-md-1">
                            <p>:</p>
                        </div>
                        <div class="col-md-7">
                            <p>{{ Carbon\Carbon::parse($payroll->pay_date)->format('d M Y') }}</p>
                        </div>
                    </div>

                </div>
                    <a href="{{ route('payrolls.index') }}" class="btn btn-secondary">Back to List</a>
                    <button type="button" id="btn-print" class="btn btn-primary"><span class="bi bi-printer"></span> Print</button>
            </div>
        </div>

    </section>
</div>

<script>
    document.getElementById('btn-print').addEventListener('click', function() {

        let printContents = document.getElementById('print-area').innerHTML;
        let originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    });
</script>

@endsection
