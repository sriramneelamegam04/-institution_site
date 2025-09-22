<!DOCTYPE html>
<html lang="en">
<head>
  <?php include 'head.php'; ?>
  <link rel="stylesheet" href="/assets/css/career-enquiry.css">
</head>
<body>
  <?php include 'header.php'; ?>

  <!-- Breadcrumb -->
  <section class="breadcrump-section">
    <div class="overlay"></div>
    <div class="container-fluid h-100 d-flex align-items-center">
      <div class="breadcrumb-content px-5">
        <ul class="breadcrumb mb-0">
          <li><a href="/index.php">Home</a></li>
          <li><span class="mx-2">></span></li>
          <li>Career Enquiry</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Enquiry Form -->
  <section class="enquiry-section">
    <div class="container">
      <h2 class="form-title">Career Enquiry</h2>

      <form id="careerForm" enctype="multipart/form-data" novalidate>
        <div class="grid">
          <div class="form-group">
            <label>First Name <span>*</span></label>
            <input type="text" name="first_name" required maxlength="100">
          </div>

          <div class="form-group">
            <label>Last Name <span>*</span></label>
            <input type="text" name="last_name" required maxlength="100">
          </div>

          <div class="form-group">
            <label>Email <span>*</span></label>
            <input type="email" name="email" required maxlength="150">
          </div>

          <div class="form-group">
            <label>Mobile <span>*</span></label>
            <input type="tel" name="mobile" required pattern="[0-9]{10,15}" maxlength="15" placeholder="Digits only">
          </div>

          <div class="form-group">
            <label>Graduation Year <span>*</span></label>
            <input type="number" name="graduation" required min="1970" max="2099" step="1" placeholder="YYYY">
          </div>

          <div class="form-group">
            <label>Gender <span>*</span></label>
            <select name="gender" required>
              <option value="">Select</option>
              <option value="male">Male</option>
              <option value="female">Female</option>
              <option value="other">Other</option>
            </select>
          </div>

          <div class="form-group">
            <label>Experience (years) <span>*</span></label>
            <input type="number" name="experience" required min="0" max="60" step="1">
          </div>

          <div class="form-group">
            <label>Current CTC (₹) <span>*</span></label>
            <input type="number" name="current_ctc" required min="0" step="0.01">
          </div>

          <div class="form-group">
            <label>Expected CTC (₹) <span>*</span></label>
            <input type="number" name="expected_ctc" required min="0" step="0.01">
          </div>

          <div class="form-group">
            <label>Notice Period <span>*</span></label>
            <input type="text" name="notice_period" required maxlength="50" placeholder="e.g., 30 days / Immediate">
          </div>

          <div class="form-group">
            <label>Current Employer <span>*</span></label>
            <input type="text" name="current_employer" required maxlength="150">
          </div>

          <div class="form-group full">
            <label>Skill Set <span>*</span></label>
            <textarea name="skill_set" required rows="3" placeholder="List your key skills..."></textarea>
          </div>

          <div class="form-group full">
            <label>Heard About Us (optional)</label>
            <textarea name="heard_about" rows="2" placeholder="(Optional)"></textarea>
          </div>

          <div class="form-group">
            <label>Current Location <span>*</span></label>
            <input type="text" name="current_location" required maxlength="150">
          </div>

          <div class="form-group">
            <label>Upload Resume (PDF/DOC/DOCX, max 5MB) <span>*</span></label>
            <input type="file" name="resume_path" accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document">
          </div>
        </div>

        <button type="submit" class="btn-submit">Submit Enquiry</button>
      </form>
    </div>
  </section>

  <!-- Toast -->
  <div id="toast"></div>

  <?php include 'footer.php'; ?>
  <script src="script/career.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
</body>
</html>
