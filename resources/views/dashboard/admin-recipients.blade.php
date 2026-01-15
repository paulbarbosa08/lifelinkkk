<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin | Recipients List</title>
  <link rel="stylesheet" href="{{ asset('frontend/css/Admin-View.css') }}">
</head>

<body>

<header class="dashboard-header">
  <div class="header-left">
    <img src="{{ asset('frontend/images/LOGO-LIFELINK.png') }}" class="logo" alt="LifeLink Logo">
    <div class="header-title">
      <span class="title-top">Admin</span>
      <span class="title-bottom">Recipients</span>
    </div>
  </div>

  <form action="{{ url('/logout') }}" method="POST" style="margin:0;">
    @csrf
    <button type="submit" class="btn-logout">Logout</button>
  </form>
</header>

<div class="main-container">

  <h1 class="page-title">Recipients List</h1>
  <a href="{{ route('admin.dashboard') }}" class="back-btn">← Back to Admin Dashboard</a>

  <div class="table-card">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Receiver ID</th>
          <th>Full Name</th>
          <th>Email</th>
          <th>Contact</th>
          <th>Sex</th>
          <th>Age</th>
          <th>Blood Type</th>
          <th>Latest Organ Needed</th>
          <th>Urgency</th>
          <th>Status</th>
          <th>Date Requested</th>
          <th>Action</th>
        </tr>
      </thead>

      <tbody>
        @forelse($recipients as $r)
          <tr>
            <td>{{ $r->receiver_id }}</td>
            <td>{{ $r->receiver_fullname }}</td>
            <td>{{ $r->receiver_email }}</td>
            <td>{{ $r->receiver_contactno }}</td>
            <td>{{ $r->receiver_sex }}</td>
            <td>{{ $r->receiver_age }}</td>
            <td><span class="badge blue">{{ $r->receiver_bloodtype ?? '—' }}</span></td>
            <td>{{ $r->organ_needed ?? '—' }}</td>

            <td>
              @php $u = $r->urgency_level ?? 'Medium'; @endphp
              <span class="badge {{ $u === 'High' ? 'red' : ($u === 'Low' ? 'gray' : 'green') }}">
                {{ $u }}
              </span>
            </td>

            <td>
              @php
                $status = $r->status ?? 'Waiting';
                $statusLabel = ($status === 'Completed') ? 'Complete' : $status;
              @endphp
              <span class="badge gray">{{ $statusLabel }}</span>
            </td>

            <td>{{ $r->date_requested ?? '—' }}</td>

            <td style="display:flex; gap:8px; flex-wrap:wrap; align-items:center;">
              {{-- EMAIL --}}
              <a
                class="action-btn"
                style="background:#4AA8D0; color:#fff; text-decoration:none; padding:8px 12px; border-radius:10px; font-weight:700;"
                target="_blank"
                href="https://mail.google.com/mail/?view=cm&fs=1&to={{ urlencode($r->receiver_email) }}&su={{ urlencode('LifeLink Match Update') }}&body={{ urlencode('Hello '.$r->receiver_fullname.',%0D%0A%0D%0AWe have an update regarding your organ request: '.$r->organ_needed.'.%0D%0A%0D%0APlease contact the coordinator for next steps.%0D%0A%0D%0A- LifeLink Admin') }}"
              >
                Email
              </a>

              {{-- COMPLETE --}}
              @if(($r->status ?? 'Waiting') !== 'Completed' && !empty($r->organ_needed_id))
                <form
                  action="{{ route('admin.recipients.complete', $r->organ_needed_id) }}"
                  method="POST"
                  style="margin:0;"
                  onsubmit="return confirm('Mark as COMPLETE? This will insert into organreceived + set status=Completed.')"
                >
                  @csrf
                  <button type="submit" class="action-btn" style="background:#529E57; color:#fff; padding:8px 12px; border-radius:10px; font-weight:700; border:none; cursor:pointer;">
                    Complete
                  </button>
                </form>
              @else
                <span class="badge green">Complete</span>
              @endif
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="12">No recipients found.</td>
          </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>

<footer class="dashboard-footer"></footer>
</body>
</html>
