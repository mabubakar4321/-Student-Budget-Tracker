@extends('Student.layout')

@section('content')
<div class="container py-4">

    <!-- Search -->
    <form action="{{ url('searchdata') }}" method="get" class="mb-4 d-flex justify-content-center">
        <input type="search" name="search" id="search" class="form-control w-50 me-2" placeholder="Search by date or title">
        <button type="submit" class="btn btn-primary">Search</button>
    </form>

    <!-- Budget Summary -->
    <div class="row g-4 mb-4 text-center justify-content-center">
        <div class="col-md-4">
            <div class="summary-card bg-budget">
                <div class="card-title">🎯 Set Budget</div>
                <h4 class="mt-2">PKR {{ $budget ?? 'N/A' }}</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card bg-total">
                <div class="card-title">💸 Total Expenses</div>
                <h4 class="mt-2">PKR {{ $totalexpenses ?? 'N/A' }}</h4>
            </div>
        </div>
        <div class="col-md-4">
            <div class="summary-card bg-remaining">
                <div class="card-title">📉 Remaining Budget</div>
                <h4 class="mt-2">PKR {{ $remaining ?? 'N/A' }}</h4>
            </div>
        </div>
    </div>

    <!-- Desktop Table View -->
    <div class="d-none d-md-block">
        <div class="table-responsive">
            <table class="table table-bordered expense-table">
                <thead class="text-center">
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Amount (PKR)</th>
                        <th>Date</th>
                        <th>Note</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody class="text-center">
                    @foreach ($expense as $item)
                        <tr>
                            <td>{{ $item->id }}</td>
                            <td>{{ $item->title }}</td>
                            <td><span class="badge bg-success">{{ $item->amount }}</span></td>
                            <td>{{ $item->date }}</td>
                            <td>{{ $item->note }}</td>
                            <td>
                                <a href="{{ url('edit', $item->id) }}" class="btn btn-sm btn-outline-primary me-1"><i class="bi bi-pencil-square"></i> Edit</a>
                                <a href="{{ url('delete', $item->id) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Delete</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $expense->links() }}
        </div>
    </div>

    <!-- Mobile Card View -->
    <div class="d-block d-md-none">
        @foreach ($expense as $item)
            <div class="card mb-3 shadow-sm border-0 rounded-3">
                <div class="card-body">
                    <p><strong>#:</strong> {{ $item->id }}</p>
                    <p><strong>Title:</strong> {{ $item->title }}</p>
                    <p><strong>Amount:</strong> <span class="badge bg-success">{{ $item->amount }}</span></p>
                    <p><strong>Date:</strong> {{ $item->date }}</p>
                    <p><strong>Note:</strong> {{ $item->note }}</p>
                    <div class="d-flex justify-content-start mt-2">
                        <a href="{{ url('edit', $item->id) }}" class="btn btn-sm btn-outline-primary me-2"><i class="bi bi-pencil-square"></i> Edit</a>
                        <a href="{{ url('delete', $item->id) }}" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i> Delete</a>
                    </div>
                </div>
            </div>
        @endforeach
        {{ $expense->links() }}
    </div>
</div>
@endsection

@section('styles')
<style>
    body {
        background-color: #f4f7fa;
    }

    .summary-card {
        border-radius: 15px;
        box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
        padding: 20px;
        color: white;
    }

    .bg-budget {
        background: linear-gradient(135deg, #ff7e5f, #feb47b);
    }

    .bg-total {
        background: linear-gradient(135deg, #00c6ff, #0072ff);
    }

    .bg-remaining {
        background: linear-gradient(135deg, #42e695, #3bb2b8);
    }

    .card-title {
        font-weight: 600;
        font-size: 1.1rem;
    }

    .expense-table th {
        background-color: #f1f3f5;
        font-weight: 600;
    }

    .table td, .table th {
        vertical-align: middle;
    }

    .card-body p {
        margin-bottom: 0.4rem;
        font-size: 0.95rem;
    }
</style>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    @if(session('success'))
        Swal.fire({
            title: 'Success!',
            text: '{{ session("success") }}',
            icon: 'success',
            confirmButtonText: 'OK'
        });
    @endif

    @if(session('error'))
        Swal.fire({
            title: 'Error!',
            text: '{{ session("error") }}',
            icon: 'error',
            confirmButtonText: 'OK'
        });
    @endif
</script>
@endsection
