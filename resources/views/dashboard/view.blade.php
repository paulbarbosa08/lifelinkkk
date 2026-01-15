<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin View | LifeLink</title>

  <style>
    body{font-family: Arial, sans-serif; background:#fff; margin:20px;}
    h1{margin:0;}
    h2{margin-top:40px;}
    table{width:100%; border-collapse:collapse; margin-top:10px;}
    th,td{border:1px solid #ddd; padding:10px; font-size:14px; text-align:left;}
    th{background:#f3f1ef; font-weight:800;}
    .btn-del{background:#b30000; color:#fff; border:none; padding:8px 12px; border-radius:6px; cursor:pointer;}
    .btn-del:hover{background:#8f0000;}
    .topbar{display:flex; justify-content:space-between; align-items:center; margin-bottom:10px;}
    a{color:#333; text-decoration:none; font-weight:700;}
    .success{background:#e9ffe9; border:1px solid #6cc36c; padding:10px; border-radius:8px; margin-top:15px;}
  </style>
</head>
<body>

  <div class="topbar">
    <h1>Admin View</h1>
    <a href="{{ route('admin.dashboard') }}">← Back to Dashboard</a>
  </div>

  @if(session('success'))
    <div class="success">{{ session('success') }}</div>
  @endif

  {{-- ================== DONORS TABLE ================== --}}
  <h2>Donors (with Donation Summary)</h2>
  <table>
    <thead>
      <tr>
        <th>Donor ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Sex</th>
        <th>Age</th>
        <th>Blood Type</th>
        <th>Health Status</th>
        <th># Donations</th>
        <th>Last Donation Date</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      @forelse($donors as $d)
        <tr>
          <td>{{ $d->donor_id }}</td>
          <td>{{ $d->donor_fullname }}</td>
          <td>{{ $d->donor_email }}</td>
          <td>{{ $d->donor_contactno }}</td>
          <td>{{ $d->donor_sex }}</td>
          <td>{{ $d->donor_age }}</td>
          <td>{{ $d->donor_bloodtype ?? '-' }}</td>
          <td>{{ $d->donor_healthstatus ?? '-' }}</td>
          <td>{{ $d->donations_count }}</td>
          <td>{{ $d->last_donation_date ?? '-' }}</td>
          <td>
            <form action="{{ route('admin.donors.destroy', $d->donor_id) }}" method="POST"
                  onsubmit="return confirm('Reject/Delete this donor? This will remove related records too.')">
              @csrf
              @method('DELETE')
              <button class="btn-del" type="submit">Reject/Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="11">No donors yet.</td></tr>
      @endforelse
    </tbody>
  </table>

  {{-- ================== RECIPIENTS TABLE ================== --}}
  <h2>Recipients (with Latest Organ Needed)</h2>
  <table>
    <thead>
      <tr>
        <th>Receiver ID</th>
        <th>Full Name</th>
        <th>Email</th>
        <th>Contact</th>
        <th>Sex</th>
        <th>Age</th>
        <th>Blood Type</th>
        <th>Health Status</th>
        <th>Organ Needed</th>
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
          <td>{{ $r->receiver_bloodtype ?? '-' }}</td>
          <td>{{ $r->receiver_healthstatus ?? '-' }}</td>
          <td>{{ $r->organ_needed ?? '-' }}</td>
          <td>{{ $r->urgency_level ?? '-' }}</td>
          <td>{{ $r->status ?? '-' }}</td>
          <td>{{ $r->date_requested ?? '-' }}</td>
          <td>
            <form action="{{ route('admin.recipients.destroy', $r->receiver_id) }}" method="POST"
                  onsubmit="return confirm('Reject/Delete this recipient? This will remove related records too.')">
              @csrf
              @method('DELETE')
              <button class="btn-del" type="submit">Reject/Delete</button>
            </form>
          </td>
        </tr>
      @empty
        <tr><td colspan="13">No recipients yet.</td></tr>
      @endforelse
    </tbody>
  </table>

</body>
</html>
