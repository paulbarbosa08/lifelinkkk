<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Donor Form | LifeLink</title>
  <link rel="stylesheet" href="{{ asset('frontend/css/Donor-Form.css') }}">
</head>

<body>

<header class="form-header">
  <div class="header-container">
    <div class="header-left">
      <a href="{{ route('donor.dashboard') }}" class="back-link">
        <img src="{{ asset('frontend/images/Forward.png') }}" class="back-icon" alt="Back">
      </a>
      <img src="{{ asset('frontend/images/LOGO-LIFELINK.png') }}" class="form-logo" alt="LifeLink">
    </div>
    <div class="header-titles">
      <h1 class="main-title">Donor <span class="red-text">Form</span></h1>
      <p class="sub-header">Become an Organ & Tissue Donor</p>
    </div>
  </div>
</header>

<main class="form-wrapper">

<form action="{{ route('donor.form.store') }}" method="POST" id="mainDonorForm">
@csrf

{{-- ================= STEP 1 ================= --}}
<fieldset class="form-section">
  <div class="section-header">
    <div class="inner-step-title">Step 1: Donor Information</div>
  </div>

  <div class="grid-row">
    <div class="form-group full-width">
      <label>Full Name:</label>
      <input type="text" name="donor_fullname" required>
    </div>
  </div>

  <div class="grid-row">
    <div class="form-group">
      <label>Age:</label>
      <input type="number" name="donor_age" required>
    </div>
    <div class="form-group">
      <label>Sex:</label>
      <select name="donor_sex" required>
        <option value="" disabled selected>Select Sex</option>
        <option>Male</option>
        <option>Female</option>
      </select>
    </div>
  </div>

  <div class="grid-row">
    <div class="form-group two-thirds">
      <label>Address:</label>
      <input type="text" name="donor_address" required>
    </div>
    <div class="form-group one-third">
      <label>Contact Num:</label>
      <input type="tel" name="donor_contactno" required>
    </div>
  </div>

  <div class="grid-row">
    <div class="form-group">
      <label>Birth Date:</label>
      <input type="date" name="donor_dateofbirth" required>
    </div>
    <div class="form-group">
      <label>Email Address:</label>
      <input type="email" name="donor_email" value="{{ auth()->user()->email }}" readonly>
    </div>
  </div>
</fieldset>

{{-- ================= STEP 2 ================= --}}
<fieldset class="form-section">
  <div class="inner-step-title">Step 2: Medical Information</div>

  <div class="grid-row">
    <div class="form-group">
      <label>Blood Type:</label>
      <select name="donor_bloodtype" required>
        <option value="" disabled selected>Select Blood Type</option>
        <option>A+</option><option>A-</option>
        <option>B+</option><option>B-</option>
        <option>AB+</option><option>AB-</option>
        <option>O+</option><option>O-</option>
      </select>
    </div>
    <div class="form-group">
      <label>Height:</label>
      <input type="text" name="donor_height" required>
    </div>
    <div class="form-group">
      <label>Weight:</label>
      <input type="text" name="donor_weight" required>
    </div>
  </div>

  <div class="grid-row">
    <div class="form-group">
      <label>Health Status:</label>
      <select name="donor_healthstatus" required>
        <option value="" disabled selected>Select Health Status</option>
        <option value="Excellent">Excellent</option>
        <option value="Good">Good</option>
        <option value="Fair">Fair</option>
        <option value="Poor">Poor</option>
      </select>
    </div>
    <div class="form-group">
      <label>Blood Pressure:</label>
      <input type="text" name="donor_bloodpressure" required>
    </div>
  </div>

  <div class="grid-row">
    <div class="form-group">
      <label>Last Check-Up Date:</label>
      <input type="date" name="donor_lastcheckupdate" required>
    </div>
    {{-- ✅ REMOVED REMARKS INPUT --}}
  </div>
</fieldset>

{{-- ================= STEP 3 ================= --}}
<fieldset class="form-section">
  <div class="inner-step-title">Step 3: Organ Donation</div>

  <div class="grid-row">
    <div class="form-group">
      <label>Organ Donated:</label>
      <input type="text" name="organ_donated" required>
    </div>
    <div class="form-group">
      <label>Date of Donation:</label>
      <input type="date" name="date_donation" required>
    </div>
  </div>
</fieldset>

{{-- ================= STEP 4 ================= --}}
<fieldset class="form-section">
  <div class="inner-step-title">Step 4: Hospital Information</div>

  <div class="form-group">
    <label>Hospital Name:</label>
    <input type="text" name="hospital_name" required>
  </div>

  <div class="grid-row">
    <div class="form-group two-thirds">
      <label>Hospital Address:</label>
      <input type="text" name="hospital_address" required>
    </div>
    <div class="form-group one-third">
      <label>Contact Number:</label>
      <input type="tel" name="hospital_contact" required>
    </div>
  </div>
</fieldset>

{{-- ================= STEP 5 ================= --}}
<fieldset class="form-section">
  <div class="inner-step-title">Step 5: Doctor Information</div>

  <div class="grid-row">
    <div class="form-group">
      <label>Doctor Name:</label>
      <input type="text" name="doctor_name" required>
    </div>
    <div class="form-group">
      <label>Department:</label>
      <input type="text" name="department" required>
    </div>
  </div>
</fieldset>

{{-- ================= CONSENT CHECKBOX ONLY (NO DB) ================= --}}
<section class="pledge-area">
  <h3>Donor Commitment & Consent</h3>
  <p>
    By checking the box below, you confirm that you voluntarily agree to register as an organ & tissue donor through LifeLink,
    and you understand that your information will be reviewed by authorized personnel for matching and validation.
  </p>

  <div style="display:flex; gap:12px; align-items:flex-start; margin-top:15px;">
    <input type="checkbox" name="accepted" id="accepted" required style="width:18px; height:18px; margin-top:4px;">
    <label for="accepted" style="font-weight:600; color:#333;">
      I agree to the terms and I give my consent to proceed.
    </label>
  </div>
</section>

<footer class="form-actions">
  <button type="reset" class="btn-gray">Delete</button>

  <div class="right-actions">
    <button type="submit" class="btn-green">Submit Form</button>
  </div>
</footer>

</form>
</main>

<footer class="main-footer"></footer>

</body>
</html>
