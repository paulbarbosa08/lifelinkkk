<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Donors List</title>
  <link rel="stylesheet" href="{{ asset('frontend/css/Admin-View.css') }}">
</head>

<body>

<header class="dashboard-header">
  <div class="header-left">
    <img src="{{ asset('frontend/images/LOGO-LIFELINK.png') }}" class="logo" alt="LifeLink Logo">
    <div class="header-title">
      <span class="title-top">Admin</span>
      <span class="title-bottom">Donors</span>
    </div>
  </div>

  <form action="{{ route('logout') }}" method="POST" style="margin:0;">
    @csrf
    <button type="submit" class="btn-logout">Logout</button>
  </form>
</header>

<div class="main-container">
  <h1 class="page-title">Donors List</h1>

  <a href="{{ route('admin.dashboard') }}" class="back-btn">← Back to Admin Dashboard</a>

  <div class="table-card">
    <table class="admin-table">
      <thead>
  <tr>
    <th>Donation ID</th>  
    <th>Donor ID</th>
    <th>Full Name</th>
    <th>Blood Type</th>
    <th>Organ Donated</th>
    <th>Health Status</th>
    <th>Action</th>
  </tr>
</thead>

      <tbody>
  @forelse($rows as $r)
    <tr>
      <td>{{ $r->donation_id }}</td> {{-- ✅ new --}}
      <td>{{ $r->donor_id }}</td>
      <td>{{ $r->donor_fullname }}</td>
      <td><span class="badge blue">{{ $r->donor_bloodtype ?? '—' }}</span></td>
      <td>{{ $r->organ_donated ?? '—' }}</td>
      <td>{{ $r->donor_healthstatus ?? '—' }}</td>
      <td>
        <form action="{{ route('admin.donations.reject', $r->donation_id) }}" method="POST"
              onsubmit="return confirm('Reject this donation record?')">
          @csrf
          @method('DELETE')
          <button type="submit" class="action-btn reject">Reject</button>
        </form>
      </td>
    </tr>
  @empty
    <tr>
      <td colspan="7">No donor donations found.</td>
    </tr>
  @endforelse
</tbody>

    </table>
  </div>
</div>

<footer class="dashboard-footer"></footer>
</body>
</html>
