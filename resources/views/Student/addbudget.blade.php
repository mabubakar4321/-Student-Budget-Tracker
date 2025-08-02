@extends('Student.layout')

@section('content')
<div class="container mt-5 d-flex justify-content-center">
    <div class="card shadow p-4 w-100" style="max-width: 500px;">
        <h4 class="mb-3 text-center">Set Your Monthly Budget</h4>

        {{-- Alert Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Budget Form --}}
        <form action="{{ url('addbudgets') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="amount" class="form-label">Monthly Budget</label>
                <input type="number" name="amount" id="amount" class="form-control" placeholder="Enter your Monthly budget" required>
            </div>
            <div class="d-grid">
                <button type="submit" class="btn btn-primary">Set Budget</button>
            </div>
        </form>
    </div>
</div>

{{-- Current Budget Display --}}
@if(isset($budget))
<div class="container mt-4 d-flex justify-content-center">
    <div class="card shadow-sm border-primary px-4 py-3 d-flex align-items-center flex-column text-center" style="max-width: 450px; width: 100%;">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-wallet2 text-primary fs-4"></i>
            <h5 class="m-0 fw-semibold text-primary">Your Current Budget</h5>
        </div>
        <div class="fs-5 fw-bold text-dark mb-3">PKR {{ number_format($budget->amount, 2) }}</div>
        <a href="{{ url('deletebudget', $budget->id) }}" class="btn btn-outline-danger btn-sm px-4">
            <i class="bi bi-trash me-1"></i> Delete Budget
        </a>
    </div>
</div>
@endif

@endsection
