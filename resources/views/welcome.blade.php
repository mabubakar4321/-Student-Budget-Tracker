<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Expense Tracker Login</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <!-- External stylesheet (if any) -->
    <link rel="stylesheet" href="{{ asset('styles.css') }}">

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

      /* ✅ UPDATED ERROR INPUT COLORS */
      .form-group.error input {
        background-color: #fff9db; /* light yellow background */
        border: 1px solid #ffc107; /* orange border */
      }

      .login-button {
        width: 100%;
        padding: 10px;
        background-color: #007bff;
        color: #fff;
        border: none;
        border-radius: 6px;
        font-weight: bold;
      }

      .login-button:hover {
        background-color: #0056b3;
      }
    </style>
</head>
<body>
    <div>
        @if(session('error'))
        <script>
            alert("{{ session('error') }}");
        </script>
        @endif
    </div>

    <div class="container">
        <div class="left-panel">
            <h1>Expense Tracker</h1>
            <p>Expense tracker helps you take control of your finances by logging and organizing daily expenses. Visual tools such as charts, graphs, and detailed summaries to help better analyze spending patterns, spot trends, and establish budgets.</p>
            <hr>
            <p class="track-text">Start tracking your expenses today.</p>
            <a href="{{ route('Register') }}" class="btn btn-primary">Get Started</a>
        </div>

        <div class="right-panel">
            <h2>Login</h2>
            <form action="{{ url('Student/login') }}" method="post">
                @csrf
                <div class="form-group error">
                    <label><span class="icon">📧</span> Email*</label>
                    <input type="email" name="email" placeholder="Enter your email">
                </div>
                <div class="form-group error">
                    <label><span class="icon">🔒</span> Password*</label>
                    <input type="password" name="password" placeholder="Enter your password">
                </div>
                <button type="submit" class="login-button">Login</button>
                <p class="register">New to expense tracker? <a href="{{ route('Register') }}">Register here</a></p>
            </form>
        </div>
    </div>
</body>
</html>
