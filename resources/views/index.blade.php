@extends('layouts.app')

@section('content')
<main class="main">

<!-- About Section -->
<section id="about" class="about section py-5">
  <div class="container">
    <div class="row align-items-center justify-content-between">

      <!-- Image Slider -->
      <div class="col-lg-6 mb-4 mb-lg-0 order-lg-2" data-aos="fade-left">
        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": { "delay": 4000 },
              "slidesPerView": 1,
              "pagination": { "el": ".swiper-pagination", "clickable": true }
            }
          </script>
          <div class="swiper-wrapper">
          
            <div class="swiper-slide">
              <img src="{{ asset('img/research_team.jpg') }}" alt="Research Team" class="img-fluid rounded shadow" style="max-height:400px; object-fit:cover; width:100%;">
            </div>
              <div class="swiper-slide">
              <img src="{{ asset('img/lab_equipment.jpg') }}" alt="Lab Equipment" class="img-fluid rounded shadow" style="max-height:400px; object-fit:cover; width:100%;">
            </div>
            <div class="swiper-slide">
              <img src="{{ asset('img/automation_process.jpg') }}" alt="Automation Process" class="img-fluid rounded shadow" style="max-height:400px; object-fit:cover; width:100%;">
            </div>
            <div class="swiper-slide">
              <img src="{{ asset('img/woman.jpg') }}" alt="woman working" class="img-fluid rounded shadow" style="max-height:400px; object-fit:cover; width:100%;">
            </div>
          </div>
          <div class="swiper-pagination"></div>
        </div>
      </div>

      <!-- Text Content -->
      <div class="col-lg-5 order-lg-1" data-aos="fade-right">
        <span class="section-subtitle d-block mb-2 text-uppercase text-primary fw-bold">WELCOME</span>
<h1 class="mb-4 fw-bold text-uppercase" style="font-size:2.2rem; line-height:1.4;">
  SMART LAB AUTOMATION SYSTEM
</h1>

<p class="text-uppercase" style="font-size:1.05rem; line-height:1.7;">
  OUR PLATFORM SIMPLIFIES LABORATORY OPERATIONS — MANAGE EXPERIMENTS, 
  AUTOMATE DATA COLLECTION, TRACK EQUIPMENT USAGE, AND GENERATE REPORTS 
  WITH EASE. A MODERN WAY TO RUN SMART LABS.
</p>

<a href="https://en.wikipedia.org/wiki/Help:Getting_started" class="btn btn-primary mt-3 px-4 py-2 text-uppercase">GET STARTED</a>

      </div>

    </div>
  </div>
</section>

<!-- 🔍 Dedicated Professional Search Bar Section -->
<section class="hero-search-section py-5 bg-light">
  <div class="container text-center">
    <h3 class="fw-bold mb-3" data-aos="fade-up">Check Your Product or Test Status</h3>
    <p class="text-muted mb-4" data-aos="fade-up" data-aos-delay="100">
      Enter your Test code or product code to get real-time updates instantly.
    </p>

    <form action="{{ route('products.search') }}" method="GET" class="d-flex justify-content-center shadow-lg rounded-pill overflow-hidden p-1" style="max-width:700px; margin:auto;" data-aos="fade-up" data-aos-delay="200">
      <span class="input-group-text bg-white border-0">
        <i class="bi bi-search text-primary fs-5"></i>
      </span>
      <input type="text" name="query" class="form-control border-0 px-3" placeholder="Enter Product code or Test code..." required style="height:55px; font-size:1rem;">
      <button type="submit" class="btn btn-primary px-4" style="height:55px;">Check Status</button>
    </form>
  </div>
</section>

  <!-- About 2 Section -->
  <section id="about-2" class="about-2 section light-background py-5">
    <div class="container">
      <div class="row align-items-center">
        
        <!-- Image -->
        <div class="col-lg-5 mb-4 mb-lg-0 text-center" data-aos="fade-up">
          <img src="{{ asset('img/lab_team.jpg') }}" alt="Lab Team" class="img-fluid rounded shadow">
        </div>

        <!-- Text -->
        <div class="col-lg-6 offset-lg-1" data-aos="fade-up" data-aos-delay="100">
          <span class="content-subtitle">Our Mission</span>
          <h2 class="content-title">Digital Transformation for Modern Laboratories</h2>
          <p class="lead">
            We aim to empower labs with cutting-edge automation solutions, enabling researchers to focus on science while we handle the operations.
          </p>
          <p>
            From equipment tracking to experiment management, our system ensures accuracy, efficiency, and compliance in every process.
          </p>
          <a href="https://en.wikipedia.org/wiki/Explore_%26_More_Children%27s_Museum" class="btn btn-outline-primary">Explore More</a>
        </div>
      </div>
    </div>
  </section>
  

  <!-- Stats Section -->
  <section id="stats" class="stats section py-5 light-background">
    <div class="container">
      <div class="row align-items-center">
        
        <!-- Image -->
        <div class="col-lg-5 mb-4 mb-lg-0" data-aos="fade-right">
          <img src="{{ asset('img/lab_stats.jpg') }}" alt="Lab Stats" class="img-fluid rounded shadow">
        </div>

        <!-- Text -->
        <div class="col-lg-6 offset-lg-1" data-aos="fade-left">
          <span class="content-subtitle">Why Us</span>
          <h2 class="content-title">Efficiency • Accuracy • Innovation</h2>
          <p class="lead">
            Lab Automation reduces human errors, increases productivity, and helps labs achieve faster results with complete data security.
          </p>
          <p>
            Trusted by researchers, universities, and industries — our system is built to handle modern scientific challenges.
          </p>
        </div>
      </div>
    </div>
  </section>
  <!-- Our Technology Section -->
<section id="technology" class="technology section py-5 bg-light">
  <div class="container">
    <div class="section-title text-center mb-5" data-aos="fade-up">
      <h2 class="fw-bold">OUR TECHNOLOGY</h2>
      <p class="text-muted">Cutting-edge solutions powering the future of laboratory automation</p>
    </div>

    <div class="row g-4">
      <!-- Feature 1 -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
        <div class="card h-100 text-center shadow rounded p-4">
          <div class="mb-3">
            <i class="bi bi-cpu fs-1 text-primary"></i>
          </div>
          <h5 class="fw-bold">Automated Data Collection</h5>
          <p class="text-muted">Seamlessly capture and store lab results with zero manual errors.</p>
        </div>
      </div>

      <!-- Feature 2 -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
        <div class="card h-100 text-center shadow rounded p-4">
          <div class="mb-3">
            <i class="bi bi-gear-wide-connected fs-1 text-success"></i>
          </div>
          <h5 class="fw-bold">Smart Experiment Tracking</h5>
          <p class="text-muted">Monitor progress and manage lab experiments in real-time.</p>
        </div>
      </div>

      <!-- Feature 3 -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="card h-100 text-center shadow rounded p-4">
          <div class="mb-3">
            <i class="bi bi-robot fs-1 text-danger"></i>
          </div>
          <h5 class="fw-bold">AI-Powered Analysis</h5>
          <p class="text-muted">Get accurate insights faster with artificial intelligence models.</p>
        </div>
      </div>

      <!-- Feature 4 -->
      <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="card h-100 text-center shadow rounded p-4">
          <div class="mb-3">
            <i class="bi bi-clipboard-data fs-1 text-warning"></i>
          </div>
          <h5 class="fw-bold">Seamless Reporting</h5>
          <p class="text-muted">Generate detailed reports instantly for smarter decision-making.</p>
        </div>
      </div>
    </div>
  </div>
</section>


  <!-- Blog Section -->
  <section id="blog-posts" class="blog-posts section py-5">
    <div class="container section-title text-center mb-5" data-aos="fade-up">
      <p>Latest Updates</p>
      <h2>Research & News</h2>
    </div>
    <div class="container">
      <div class="row gy-4">
        
        <div class="col-md-6 col-lg-4">
          <div class="post-entry card shadow h-100" data-aos="fade-up" data-aos-delay="100">
            <img src="{{ asset('img/research_ai.jpg') }}" alt="AI Research" class="card-img-top rounded">
            <div class="card-body">
              <h5 class="card-title">AI IN LAB AUTOMATION</h5>
              <p class="card-text">AI helps labs work smarter by automating routine tasks, analyzing data quickly, and reducing errors — making research faster and more accurate.</p>
            </div>
          </div>
        </div>
<div class="col-md-6 col-lg-4">
  <div class="post-entry card shadow h-100" data-aos="fade-up" data-aos-delay="200">
    <img src="{{ asset('img/digital_lab.jpg') }}" alt="Digital Lab" class="card-img-top rounded">
    <div class="card-body">
      <h5 class="card-title">FUTURE OF DIGITAL LABORATORIES</h5>
      <p class="card-text">Digital labs are transforming research with cloud systems, smart equipment, and real-time collaboration, creating more efficient and connected science.</p>
    </div>
  </div>
</div>

<div class="col-md-6 col-lg-4">
  <div class="post-entry card shadow h-100" data-aos="fade-up" data-aos-delay="300">
    <img src="{{ asset('img/lab_innovation.jpg') }}" alt="Innovation" class="card-img-top rounded">
    <div class="card-body">
      <h5 class="card-title">INNOVATIONS IN SCIENTIFIC RESEARCH</h5>
      <p class="card-text">New technologies in automation and data analytics are driving groundbreaking discoveries, helping scientists achieve results with greater speed and precision.</p>
    </div>
  </div>
</div>

      </div>
    </div>
  </section>

    <!-- Testimonials / Partners Section -->
<section id="testimonials" class="testimonials section py-5" style="background:#f9fcff;">
  <div class="container section-title text-center mb-5" data-aos="fade-up">
    <p>Trusted By</p>
    <h2>Our Partners & Researchers</h2>
  </div>

  <div class="container" data-aos="fade-up">
    <div class="swiper init-swiper">
      <script type="application/json" class="swiper-config">
        {
          "loop": true,
          "speed": 600,
          "autoplay": { "delay": 3000 },
          "slidesPerView": 1,
          "spaceBetween": 30,
          "pagination": { "el": ".swiper-pagination", "clickable": true },
          "breakpoints": {
            "768": { "slidesPerView": 2 },
            "1200": { "slidesPerView": 3 }
          }
        }
      </script>

      <div class="swiper-wrapper text-center">
        <!-- Partner 1 -->
        <div class="swiper-slide">
          <div style="padding:20px; background:#fff; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
            <img src="{{ asset('img/university.jpg') }}" alt="University Partner"
              style="width:150px; height:150px; object-fit:cover; border-radius:50%; margin-bottom:15px;">
            <h5 style="margin:0; font-weight:600;">Senior Consultants</h5>
            <p style="font-size:14px; color:#555;">“Our Senior Consultants drive innovation and accuracy in every aspect of Lab Automation.”</p>
          </div>
        </div>

        <!-- Partner 2 -->
        <div class="swiper-slide">
          <div style="padding:20px; background:#fff; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
            <img src="{{ asset('img/industry_partner.jpg') }}" alt="Industry Partner"
              style="width:150px; height:150px; object-fit:cover; border-radius:50%; margin-bottom:15px;">
            <h5 style="margin:0; font-weight:600;">Industry Partners</h5>
            <p style="font-size:14px; color:#555;">"Industry Partners bring innovation and collaboration to Lab Automation."
</p>
          </div>
        </div>

        <!-- Partner 3 -->
        <div class="swiper-slide">
          <div style="padding:20px; background:#fff; border-radius:15px; box-shadow:0 4px 10px rgba(0,0,0,0.1);">
            <img src="{{ asset('img/research_lab.jpg') }}" alt="Research Lab"
              style="width:150px; height:150px; object-fit:cover; border-radius:50%; margin-bottom:15px;">
            <h5 style="margin:0; font-weight:600;">Research Lab</h5>
            <p style="font-size:14px; color:#555;">"Research Lab drive scientific breakthroughs that power the future of Lab Automation."</p>
          </div>
        </div>
      </div>

      <!-- Pagination dots -->
      <div class="swiper-pagination mt-4"></div>
    </div>
  </div>
</section>

</main>
@endsection
