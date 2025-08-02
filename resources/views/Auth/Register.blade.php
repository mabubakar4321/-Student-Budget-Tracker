<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Expense Tracker</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('style2.css') }}">

    <!-- Responsive CSS for Mobile -->
    <style>
      @media (max-width: 576px) {
        html, body {
          height: 100%;
          margin: 0;
          padding: 0;
        }
        body {
          display: flex;
          justify-content: center;
          align-items: center;
          background: #f0f2f5;
        }
        .container {
          width: 100%;
          max-width: 500px;
          padding: 40px 20px;
          background: #fff;
          box-shadow: 0 0 10px rgba(0,0,0,0.1);
          border-radius: 8px;
        }
      }
    </style>
</head>
<body>
    <div class="container">
        <div class="left-panel">
            <h1>Expense Tracker</h1>
            <p>Expense tracker helps you take control of your finances by logging and organizing daily expenses. Visual tools such as charts, graphs, and detailed summaries to help better analyze spending patterns, spot trends, and establish budgets.</p>
            <hr>
            <p class="track-text">Start tracking your expenses today.</p>
            <a href="{{ url('/') }}" class="btn btn-primary">Get Started</a>
        </div>

        <div class="right-panel">
            <h2>Register</h2>
            <form action="{{ url('Student/Register') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label><span class="icon">👤</span> Name*</label>
                    <input type="text" name="name" class="form-control" placeholder="Enter your name" value="{{ old('name') }}">
                </div>

                <div class="form-group">
                    <label><span class="icon">📧</span> Email*</label>
                    <input type="email" name="email" class="form-control" placeholder="Enter your email" value="{{ old('email') }}">
                </div>

                <div class="form-group">
                    <label><span class="icon">🔒</span> Password*</label>
                    <input type="password" name="password" class="form-control" placeholder="Enter your password">
                </div>

                <div class="form-group">
                    <label><span class="icon">🔒</span> Confirm Password*</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Confirm your password">
                </div>

                <button type="submit" class="login-button btn btn-success mt-3">Register</button>

                <p class="register mt-2">Already have an account? <a href="{{ url('/') }}">Login here</a></p>
            </form>
        </div>
    </div>

    <!-- Success Message -->
    @if(session('success'))
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Success',
            text: '{{ session('success') }}',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
    @endif

    <!-- Validation Errors -->
    @if($errors->any())
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Validation Error',
            html: `{!! implode('<br>', $errors->all()) !!}`,
            confirmButtonColor: '#d33'
        });
    </script>
    @endif
</body>
</html>
