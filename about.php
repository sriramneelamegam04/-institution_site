<!DOCTYPE html>
<html lang="en">

<head>
  <?php include 'head.php' ?>
</head>

<body>
  <?php include 'header.php' ?>

  <!-- Breadcrumb Section -->
  <section class="breadcrump-section">
    <div class="overlay"></div>
    <div class="container-fluid h-100 d-flex align-items-center">
      <div class="breadcrumb-content px-5">
        <ul class="breadcrumb mb-0">
          <li><a href="index.php">Home</a></li>
          <li><span class="mx-2">></span></li>
          <li>About Us</li>
        </ul>
      </div>
    </div>
  </section>

  <!-- About Section -->
  <section class="about-section">
    <div class="container">
      <div class="row align-items-center g-5">
        <!-- Left: Founder Image + Description -->
        <div class="col-md-6 text-center">
          <img src="images/ceo-sample-img.jpg" alt="Founder" class="founder-image img-fluid mb-4">
          <p class="founder-description px-3">
            Mr. [Owner's Full Name], the visionary Founder and Chairman, brings decades of experience in the education sector. He established this institution with a mission to cultivate academic excellence and strong ethical values in a nurturing environment.
          </p>
        </div>

        <!-- Right: CEO Content -->
        <div class="col-md-6 ps-md-4">
          <h2 class="about-title">Message from the Chairman</h2>
          <p class="about-description">
            At our institution, we believe that education is not just about acquiring knowledge, but also about developing character, leadership, and a sense of social responsibility. Our goal is to provide every child with the foundation they need to thrive in an ever-changing world.
          </p>
          <p class="about-description">
            Our Chairman has consistently emphasized the importance of holistic learning, blending academics with values, discipline, and creativity. Under his leadership, the school has grown into a center of excellence that inspires both students and educators to reach their highest potential.
          </p>
        </div>
      </div>
    </div>
  </section>


  <!-- Vision & Mission Section -->
  <section class="vision-mission-section py-5">
    <div class="container">
      <div class="text-center mb-5">
        <h2 class="about-title">Our Vision & Mission</h2>
      </div>
      <div class="row g-4">
        <!-- Vision -->
        <div class="col-md-6">
          <div class="vm-box p-4 h-100 shadow-sm bg-white rounded-4">
            <div class="d-flex align-items-start mb-3">
              <div class="icon-circle bg-pink">
                <i class="bi bi-eye-fill"></i>
              </div>
              <h4 class="ms-3 fw-semibold text-dark">Our Vision</h4>
            </div>
            <p class="about-description">
              To be a transformative educational institution that inspires and equips students to become lifelong learners, critical thinkers, and compassionate global citizens. We envision a future where our students lead with integrity, adapt confidently to a changing world, and contribute meaningfully to society.
            </p>
          </div>
        </div>

        <!-- Mission -->
        <div class="col-md-6">
          <div class="vm-box p-4 h-100 shadow-sm bg-white rounded-4">
            <div class="d-flex align-items-start mb-3">
              <div class="icon-circle bg-pink">
                <i class="bi bi-bullseye"></i>
              </div>
              <h4 class="ms-3 fw-semibold text-dark">Our Mission</h4>
            </div>
            <p class="about-description">
              Our mission is to foster an inclusive, innovative, and value-based learning environment where every child is encouraged to discover their strengths and achieve their full potential. We are committed to providing academic excellence, character education, and holistic development that empowers students to thrive intellectually, emotionally, socially, and ethically.
            </p>
          </div>
        </div>
      </div>
    </div>
  </section>



  <!-- Counter Section -->

  <section class="counter-section">
    <div class="container">
      <div class="row justify-content-center text-center">
        <!-- Counter Item -->
        <div class="col-6 col-md-2 mb-4">
          <div class="counter-icon mb-3">
            <i class="bi bi-hourglass-split"></i>
          </div>
          <h2 class="counter-value" data-count="864">0</h2>
          <p class="counter-label">Teaching Hours</p>
        </div>

        <div class="col-6 col-md-2 mb-4">
          <div class="counter-icon mb-3">
            <i class="bi bi-egg-fried"></i>
          </div>
          <h2 class="counter-value" data-count="928">0</h2>
          <p class="counter-label">Meals Per Year</p>
        </div>

        <div class="col-6 col-md-2 mb-4">
          <div class="counter-icon mb-3">
            <i class="bi bi-book"></i>
          </div>
          <h2 class="counter-value" data-count="46">0</h2>
          <p class="counter-label">Morning Sessions</p>
        </div>

        <div class="col-6 col-md-2 mb-4">
          <div class="counter-icon mb-3">
            <i class="bi bi-lightbulb-fill"></i>
          </div>
          <h2 class="counter-value" data-count="65">0</h2>
          <p class="counter-label">Activities</p>
        </div>

        <div class="col-6 col-md-2 mb-4">
          <div class="counter-icon mb-3">
            <i class="bi bi-person-video3"></i>
          </div>
          <h2 class="counter-value" data-count="54">0</h2>
          <p class="counter-label">Teachers</p>
        </div>
      </div>
    </div>
  </section>
  <?php include 'footer.php'; ?>
</body>

</html>