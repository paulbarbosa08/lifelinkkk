<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Recipient Form | LifeLink</title>
  <link rel="stylesheet" href="{{ asset('frontend/css/Recipient-Form.css') }}">
</head>

<body>

  <header class="form-header">
    <div class="header-container">
      <div class="header-left">
        <a href="{{ route('recipient.dashboard') }}" class="back-link">
           <img src="{{ asset('frontend/images/Forward.png') }}" class="back-icon" alt="Back">
        </a>
        <img src="{{ asset('frontend/images/LOGO-LIFELINK.png') }}" class="form-logo" alt="LifeLink">
      </div>
      <div class="header-titles">
        <h1 class="main-title">Recipient <span class="blue-text">Form</span></h1>
        <p class="sub-header">Priority matching based on medical urgency</p>
      </div>
    </div>
  </header>

  <main class="form-wrapper">
    <div class="intro-box">
      <p>We honor your strength and commitment to this process. We are here to walk this path with you — from registration to recovery. Your wait is our priority.</p>
    </div>

    <form action="{{ route('recipient.form.store') }}" method="POST" id="mainRecipientForm">
      @csrf

      {{-- ================= STEP 1 ================= --}}
      <fieldset class="form-section">
        <div class="section-header">
          <div class="inner-step-title">Step 1: Personal Information</div>
          <span class="id-display">Receiver ID: <span class="blue-text">Will be generated after submission</span></span>
        </div>

        <div class="grid-row">
          <div class="form-group full-width">
            <label>Full Name:</label>
            <input type="text" name="receiver_fullname" placeholder="Full Name" required>
            <small>eg. Juan Dela Cruz</small>
          </div>
        </div>

        <div class="grid-row">
          <div class="form-group">
            <label>Age:</label>
            <input type="number" name="receiver_age" placeholder="Age" required>
            <small>18 yrs old or above</small>
          </div>
          <div class="form-group">
            <label>Sex:</label>
            <select name="receiver_sex" required>
              <option value="" disabled selected>Select Sex</option>
              <option>Male</option>
              <option>Female</option>
            </select>
            <small>Male or Female</small>
          </div>
        </div>

        <div class="grid-row">
          <div class="form-group two-thirds">
            <label>Address:</label>
            <input type="text" name="receiver_address" placeholder="Address" required>
            <small>eg. 123 Main Street</small>
          </div>
          <div class="form-group one-third">
            <label>Contact Num:</label>
            <input type="tel" name="receiver_contactno" placeholder="09123456789" required>
            <small>eg. 09123456789</small>
          </div>
        </div>

        <div class="grid-row">
          <div class="form-group">
            <label>Birth Date:</label>
            <input type="date" name="receiver_dateofbirth" required>
            <small>eg. 01-01-2001</small>
          </div>
          <div class="form-group">
            <label>Email Address:</label>
            <input type="email" name="receiver_email" value="{{ auth()->user()->email }}" readonly>
            <small>Auto-filled from your account</small>
          </div>
        </div>
      </fieldset>

      {{-- ================= STEP 2 ================= --}}
      <fieldset class="form-section">
        <div class="inner-step-title">Step 2: Medical Information</div>

        <div class="grid-row">
          <div class="form-group">
            <label>Blood Type:</label>
            <select class="blood-type-dropdown" name="receiver_bloodtype" required>
              <option value="" disabled selected>Select Blood Type</option>
              <option>A+</option><option>A-</option>
              <option>B+</option><option>B-</option>
              <option>AB+</option><option>AB-</option>
              <option>O+</option><option>O-</option>
            </select>
          </div>
          <div class="form-group">
            <label>Height:</label>
            <input type="text" name="receiver_height" placeholder="eg. 170cm" required>
          </div>
          <div class="form-group">
            <label>Weight:</label>
            <input type="text" name="receiver_weight" placeholder="eg. 150 kg" required>
          </div>
        </div>

        <div class="grid-row">
          <div class="form-group">
            <label>Health Status:</label>
            <select name="receiver_healthstatus" required>
              <option value="" disabled selected>Select Health Status</option>
              <option value="Excellent">Excellent</option>
              <option value="Good">Good</option>
              <option value="Fair">Fair</option>
              <option value="Poor">Poor</option>
            </select>
          </div>

          <div class="form-group">
            <label>Blood Pressure:</label>
            <input type="text" name="receiver_bloodpressure" placeholder="eg. 120/80" required>
          </div>
        </div>

        <div class="grid-row">
          <div class="form-group">
            <label>Last Check-Up Date:</label>
            <input type="date" name="receiver_lastcheckupdate" required>
          </div>
          {{-- ✅ REMOVED REMARKS INPUT --}}
        </div>
      </fieldset>

      {{-- ================= STEP 3 ================= --}}
      <fieldset class="form-section">
        <div class="inner-step-title">Step 3: Organ Needed Information</div>

        <div class="grid-row">
          <div class="form-group">
            <label>Organ Needed:</label>
            <input type="text" name="organ_needed" placeholder="eg. Kidney" required>
          </div>
          <div class="form-group">
            <label>Date Requested:</label>
            <input type="date" name="date_requested" required>
          </div>
        </div>

        <div class="grid-row">
          <div class="form-group">
            <label>Urgency Level:</label>
            <select name="urgency_level" required>
              <option value="" disabled selected>Select urgency</option>
              <option value="Low">Low</option>
              <option value="Medium">Medium</option>
              <option value="High">High</option>
            </select>
          </div>

          <div class="form-group">
            <label>Status:</label>
            <input type="text" value="Waiting" disabled>
            <small>Auto-set by the system</small>
          </div>
        </div>
      </fieldset>

      {{-- ================= CONSENT CHECKBOX ONLY (NO DB) ================= --}}
      <section class="pledge-area">
        <h3>Recipient Commitment & Consent</h3>
        <p>
          By checking the box below, you confirm that you voluntarily apply to be registered as a transplant recipient through LifeLink,
          and you understand that your information will be reviewed by authorized personnel for matching and validation.
        </p>

        <div style="display:flex; gap:12px; align-items:flex-start; margin-top:15px;">
          <input type="checkbox" name="accepted" id="accepted" required style="width:18px; height:18px; margin-top:4px;">
          <label for="accepted" style="font-weight:600; color:#333;">
            I agree to the terms and I give my consent to proceed.
          </label>
        </div>
      </section>

      {{-- ================= ACTIONS ================= --}}
      <footer class="form-actions" style="display:flex; justify-content:space-between; align-items:center;">
        <button type="reset" class="btn-gray">Delete</button>

        <div class="right-actions" style="margin-left:auto;">
          <button type="submit" class="btn-blue-solid">Submit Form</button>
        </div>
      </footer>

    </form>
  </main>

  <footer class="main-footer"></footer>

</body>
</html>
