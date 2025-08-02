@extends('Student.layout')

@section('content')
<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
  .glass-card {
    backdrop-filter: blur(10px);
    background: rgba(255, 255, 255, 0.85);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 16px;
    box-shadow: 0 4px 18px rgba(0, 0, 0, 0.05);
  }

  .form-title {
    background: linear-gradient(135deg, #0d6efd, #4dabf7);
    color: white;
    padding: 10px 20px;
    border-radius: 16px 16px 0 0;
    text-align: center;
    font-size: 1.2rem;
    font-weight: 600;
  }

  .form-body {
    padding: 20px;
  }

  .form-label {
    font-weight: 600;
    margin-bottom: 4px;
    color: #333;
  }

  .form-control {
    border-radius: 10px;
    font-size: 0.95rem;
  }

  .btn-submit {
    background: linear-gradient(135deg, #198754, #28c76f);
    color: white;
    font-weight: 600;
    border-radius: 25px;
    transition: all 0.3s ease-in-out;
  }

  .btn-submit:hover {
    background: linear-gradient(135deg, #157347, #20c997);
  }

  .container {
    margin-top: 20px;
    margin-bottom: 20px;
  }

  .mb-3 {
    margin-bottom: 0.8rem !important;
  }
</style>

<div class="container">
  <div class="row justify-content-center">
    <div class="col-lg-6">
      <div class="glass-card">
        <div class="form-title">
          <i class="bi bi-plus-circle me-2"></i> Edit Your Expense
        </div>
        <div class="form-body">
          <form method="POST" action="{{ url('update',$data->id) }}">
            @csrf

            <!-- Title -->
            <div class="mb-3">
              <label for="title" class="form-label">Expense Title</label>
              <input type="text" value="{{ $data->title }}" name="title" class="form-control" id="title" placeholder="e.g. Transport, Stationery" required>
            </div>

            <!-- Amount -->
            <div class="mb-3">
              <label for="amount" class="form-label">Amount (PKR)</label>
              <input type="number" value="{{ $data->amount }}" name="amount" class="form-control" id="amount" placeholder="e.g. 200" required>
            </div>

            <!-- Date -->
            <div class="mb-3">
              <label for="date" class="form-label">Date</label>
              <input type="date" value="{{ $data->date }}" name="date" class="form-control" id="date" required>
            </div>

            <!-- Note -->
            <div class="mb-3">
              <label for="note" class="form-label">Note <small class="text-muted">(optional)</small></label>
              <textarea class="form-control" name="note" id="note" rows="3" placeholder="Additional details...">{{ $data->note }}</textarea>
            </div>

            <!-- Submit Button -->
            <div class="d-grid">
              <button type="submit" class="btn btn-submit">
                <i class="bi bi-check-circle me-2"></i>Save Expense
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- SweetAlert2 for Success & Error -->
@if(session('success'))
<script>
  Swal.fire({
    title: '🎉 Congratulations ❤️',
    text: '{{ session("success") }}',
    icon: 'success',
    confirmButtonText: 'OK',
    confirmButtonColor: '#198754'
  });
</script>
@endif

@if(session('error'))
<script>
  Swal.fire({
    title: '⚠️ Error',
    text: '{{ session("error") }}',
    icon: 'error',
    confirmButtonText: 'OK',
    confirmButtonColor: '#dc3545'
  });
</script>
@endif
@endsection
