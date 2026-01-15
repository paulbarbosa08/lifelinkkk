<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard Admin | LifeLink</title>
  <link rel="stylesheet" href="{{ asset('frontend/css/Admin.css') }}">
</head>

<body>

  <header class="dashboard-header">
    <div class="header-left">
      <img src="{{ asset('frontend/images/LOGO-LIFELINK.png') }}" class="logo" alt="LifeLink Logo">
      <div class="header-title">
        <span class="title-top">Admin</span>
        <span class="title-bottom">Dashboard</span>
      </div>
    </div>



    <!-- ✅ REAL LOGOUT -->
    <form action="{{ route('logout') }}" method="POST" style="margin:0;">
      @csrf
      <button type="submit" class="btn-logout">Logout</button>
    </form>
  </header>

  <div class="main-container">

    <section class="welcome-banner-wrapper">
      <div class="gray-banner">
        <div class="banner-text-content">
          <h1>Hi, <span class="highlight-green">{{ auth()->user()->name }}</span>!</h1>

          <p class="sub-text">
            <b>System Status: </b>
            <span class="highlight-active">ACTIVE</span>
          </p>
          <p class="role-text">Role: System Administrator</p>
        </div>

        <div class="admin-stats-group">
          <div class="stat-badge">
            <span class="stat-label">Total Users</span>
            <span class="stat-number">{{ $totalUsers }}</span>
          </div>

          <div class="stat-badge available">
            <span class="stat-label">Available Organs</span>
            <span class="stat-number">{{ $availableOrgans }}</span>
          </div>
        </div>
      </div>
    </section>

    <section class="admin-grid">

      <!-- ✅ VIEW DONORS -->
      <div class="admin-card">
        <div class="card-header">
          <h3>View Donors</h3>
        </div>
        <div class="card-body">
          <div class="info-row">
            View all donors and their donation records.
          </div>
          <a href="{{ route('admin.donors') }}" class="view-btn">VIEW DONORS</a>
        </div>
      </div>

      <!-- ✅ VIEW RECIPIENTS -->
      <div class="admin-card">
        <div class="card-header">
          <h3>View Recipients</h3>
        </div>
        <div class="card-body">
          <div class="info-row">
            View all recipients and their organ needed requests.
          </div>
          <a href="{{ route('admin.recipients') }}" class="view-btn">VIEW RECIPIENTS</a>
        </div>
      </div>

    </section>
  </div>

  <footer class="dashboard-footer"></footer>

</body>
</html>
