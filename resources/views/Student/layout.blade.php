<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Student Expense Tracker</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to right, #f8f9fa, #e9ecef);
      overflow-x: hidden;
    }

    /* Sidebar */
    .sidebar {
      position: fixed;
      top: 0;
      left: 0;
      height: 100vh;
      width: 260px;
      background: linear-gradient(135deg, #1f1c2c, #928dab);
      padding-top: 70px;
      color: white;
      box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
      z-index: 1000;
    }

    .sidebar h5 {
      font-weight: bold;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .sidebar a {
      display: block;
      padding: 14px 25px;
      color: #ffffffd9;
      text-decoration: none;
      transition: all 0.3s ease;
      font-weight: 500;
    }

    .sidebar a:hover {
      background-color: rgba(255, 255, 255, 0.1);
      padding-left: 30px;
    }

    /* Navbar */
    .navbar {
      position: fixed;
      top: 0;
      left: 260px;
      right: 0;
      height: 70px;
      background: linear-gradient(to right, #0d6efd, #6610f2);
      display: flex;
      align-items: center;
      z-index: 999;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .navbar .navbar-brand {
      color: white;
      font-weight: 600;
      font-size: 20px;
    }

    .username {
      color: #fff;
      display: flex;
      align-items: center;
      gap: 6px;
      font-weight: 500;
    }

    .logout-btn {
      background: linear-gradient(135deg, #dc3545, #ff6f61);
      color: white;
      font-weight: 500;
      border: none;
      padding: 6px 14px;
      border-radius: 30px;
      transition: all 0.3s ease;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
      display: flex;
      align-items: center;
      gap: 5px;
      text-decoration: none;
    }

    .logout-btn:hover {
      background: linear-gradient(135deg, #c82333, #ff4e42);
      transform: scale(1.03);
    }

    /* Main Content */
    .main-content {
      margin-left: 260px;
      padding: 100px 30px 50px;
      min-height: 100vh;
    }

    /* Footer */
    footer {
      background: rgba(255, 255, 255, 0.9);
      border-top: 1px solid #dee2e6;
      padding: 15px;
      text-align: center;
      box-shadow: 0 -2px 12px rgba(0, 0, 0, 0.05);
      backdrop-filter: blur(5px);
      font-size: 15px;
      font-weight: 500;
      margin-top: 50px;
      border-radius: 12px;
    }

    .footer-credit {
      color: #6c757d;
      font-style: italic;
      font-size: 14px;
    }

    /* Responsive Design */
    @media (max-width: 992px) {
      .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        padding: 20px 0;
        text-align: center;
      }

      .sidebar a {
        display: inline-block;
        padding: 10px 15px;
      }

      .navbar {
        left: 0;
        top: 0;
        height: auto;
        padding: 10px 15px;
        flex-direction: column;
        align-items: flex-start;
      }

      .navbar .container-fluid {
        flex-direction: column;
        align-items: flex-start;
      }

      .main-content {
        margin-left: 0;
        padding: 90px 15px 50px;
      }

      footer {
        font-size: 14px;
        padding: 10px;
      }

      .username {
        font-size: 14px;
      }

      .logout-btn {
        padding: 5px 10px;
        font-size: 14px;
      }
    }

    @media (max-width: 576px) {
      .navbar .navbar-brand {
        font-size: 18px;
      }

      .sidebar h5 {
        font-size: 16px;
      }

      .footer-credit {
        font-size: 12px;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h5 class="text-center mb-4">Student Panel</h5>
    <a href="{{ url('addbudget') }}"><i class="bi bi-plus-circle me-2"></i> Add Budget</a>
    <a href="{{ url('Student/dashboard') }}"><i class="bi bi-plus-circle me-2"></i> Add Expense</a>
    <a href="{{ url('student/expense') }}"><i class="bi bi-list-check me-2"></i> Show Expenses</a>
  </div>

  <!-- Top Navbar -->
  <nav class="navbar px-4">
    <div class="container-fluid justify-content-between">
      <span class="navbar-brand">Student Expense Tracker</span>
      <div class="d-flex align-items-center gap-3">
        <span class="username"><i class="bi bi-person-circle fs-5"></i>{{ Auth()->user()->name }}</span>
        <a href="{{ url('logout') }}" class="logout-btn">
          <i class="bi bi-box-arrow-right"></i> Logout
        </a>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <div class="main-content">
    @yield('content')

    <!-- Footer -->
    <footer class="mt-5 shadow-sm">
      &copy; {{ date('Y') }} Student Expense Tracker. All rights reserved.
      <div class="footer-credit">Made by M Abu Bakar ❤️</div>
    </footer>
  </div>

  <!-- Bootstrap Bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  @yield('scripts')

</body>
</html>
