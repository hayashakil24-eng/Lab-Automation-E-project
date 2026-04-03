@extends('layouts.app')

@section('content')
<main class="main">

  <!-- Page Title -->
  <div class="page-title light-background">
    <div class="container">
      <h2 class="mb-4 fw-bold text-dark">ABOUT LAB AUTOMATION</h2>
      <nav class="breadcrumbs">
        
      </nav>
    </div>
  </div>

  <!-- About Section -->
  <section id="about-2" class="about-2 section">
    <div class="container">
      <div class="content">
        <div class="row justify-content-center align-items-center">
          <div class="col-lg-5 order-lg-2 mb-4">
            <div data-aos="fade-up" data-aos-delay="100">
 <img src="{{ asset('img/about us lab equipment.jpg') }}" alt="Lab Equipment" class="img-fluid">



            </div>
          </div>
          <div class="col-lg-5 order-lg-1">
            <div class="px-3" data-aos="fade-up">
              <span class="content-subtitle">Our Mission</span>
              <h2 class="content-title">Transforming Labs with Smart Automation</h2>
              <p class="lead">
                We aim to streamline lab operations through precision, speed, and seamless integration of technology.
              </p>
              <p class="mb-5">
                Our Lab Automation System reduces manual effort, enhances data accuracy, and boosts productivity in diagnostic labs.
              </p>
              <p>
                <a href="{{ url('/contact') }}" class="btn-get-started">Contact Us</a>
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Features Section -->
  <section id="services" class="services section light-background">
    <div class="container">
      <div class="row gy-4 justify-content-center">
        <div class="col-lg-3" data-aos="fade-up">
          <div class="services-item">
            <div class="services-icon"><i class="bi bi-gear-fill"></i></div>
            <div>
              <h3>Automated Testing</h3>
              <p>Precision testing with minimal manual intervention.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3" data-aos="fade-up" data-aos-delay="100">
          <div class="services-item">
            <div class="services-icon"><i class="bi bi-cloud-arrow-up-fill"></i></div>
            <div>
              <h3>Secure Data</h3>
              <p>Encrypted data handling and cloud-ready storage.</p>
            </div>
          </div>
        </div>
        <div class="col-lg-3" data-aos="fade-up" data-aos-delay="200">
          <div class="services-item">
            <div class="services-icon"><i class="bi bi-bar-chart-line"></i></div>
            <div>
              <h3>Real-Time Reports</h3>
              <p>Instant analytics and performance dashboards.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats Section -->
<section id="stats" class="stats section light-background">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      
      <!-- Left Image -->
      <div class="col-lg-6 mb-4 mb-lg-0" data-aos="fade-up">
        <img src="{{ asset('img/about image 2.jpg') }}" alt="Lab Stats" class="img-fluid rounded shadow">
      </div>

      <!-- Right Content -->
      <div class="col-lg-6 ps-lg-5" data-aos="fade-up">
       <span class="content-subtitle">Why Choose Us</span>
<h2 class="content-title">Empowering Labs with Intelligent Systems</h2>
        <p class="lead">
          Tailored automation for diagnostics, research, and clinical environments.
        </p>
        <p class="mb-5">
          Efficient workflows, thorough reporting, and scalable architecture for growing labs.
        </p>

        <div class="row mb-5 count-numbers text-center">
          <div class="col-4 counter" data-purecounter-start="0" data-purecounter-end="200" data-purecounter-duration="1" data-aos="fade-up" data-aos-delay="100">
            <span class="number purecounter"></span>
            <span class="d-block">Labs</span>
          </div>
          <div class="col-4 counter" data-purecounter-start="0" data-purecounter-end="1500" data-purecounter-duration="1" data-aos="fade-up" data-aos-delay="200">
            <span class="number purecounter"></span>
            <span class="d-block">Tests Processed</span>
          </div>
          <div class="col-4 counter" data-purecounter-start="0" data-purecounter-end="99.9" data-purecounter-duration="1" data-aos="fade-up" data-aos-delay="300">
            <span class="number purecounter"></span>
            <span class="d-block">Uptime %</span>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<!-- Our Process Section -->
<section id="our-process" class="py-5" style="background-color:#f0f8ff;">
  <div class="container text-center">
    <h2 class="mb-4 fw-bold text-dark">Our Process</h2>
    <p class="text-muted mb-5"> <strong>We ensure quality and safety at every stage before our products reach the market.</strong></p>

    <div class="row g-4">
      <!-- Step 1: Manufacturing -->
      <div class="col-md-3">
        <div class="process-card card h-100 shadow-sm border-0 rounded-4 bg-primary bg-gradient text-white">
          <div class="card-body d-flex flex-column align-items-center">
            <div class="mb-3">
              <i class="bi bi-gear-fill" style="font-size:2.5rem;"></i>
            </div>
            <h5 class="fw-bold">Manufacturing</h5>
            <p class="small">Products are created with precision and high standards.</p>
          </div>
        </div>
      </div>

      <!-- Step 2: Internal Testing -->
      <div class="col-md-3">
        <div class="process-card card h-100 shadow-sm border-0 rounded-4 bg-primary bg-gradient text-white">
          <div class="card-body d-flex flex-column align-items-center">
            <div class="mb-3">
              <i class="bi bi-check2-circle" style="font-size:2.5rem;"></i>
            </div>
            <h5 class="fw-bold">Internal Testing</h5>
            <p class="small">Every product undergoes strict in-house testing.</p>
          </div>
        </div>
      </div>

      <!-- Step 3: CPRI Approval -->
      <div class="col-md-3">
        <div class="process-card card h-100 shadow-sm border-0 rounded-4 bg-primary bg-gradient text-white">
          <div class="card-body d-flex flex-column align-items-center">
            <div class="mb-3">
              <i class="bi bi-award-fill" style="font-size:2.5rem;"></i>
            </div>
            <h5 class="fw-bold">CPRI Approval</h5>
            <p class="small">Products are certified by authorities before release.</p>
          </div>
        </div>
      </div>

      <!-- Step 4: Market Release -->
      <div class="col-md-3">
        <div class="process-card card h-100 shadow-sm border-0 rounded-4 bg-primary bg-gradient text-white">
          <div class="card-body d-flex flex-column align-items-center">
            <div class="mb-3">
              <i class="bi bi-box-seam" style="font-size:2.5rem;"></i>
            </div>
            <h5 class="fw-bold">Market Release</h5>
            <p class="small">Only approved products reach customers safely.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- Our Journey / Timeline Section -->
<section id="our-journey" class="py-5" style="background:#f0f8ff;">
  <div class="container text-center">
    <h2 class="mb-4 fw-bold" style="color:#0d6efd; text-decoration:none;">Our Journey</h2>
    <p class="mb-5 text-muted" style="text-decoration:none;"> <strong>From idea to global innovation in Lab Automation</strong></p>

    <div style="display:flex; flex-wrap:wrap; justify-content:center; gap:50px; position:relative;">

      <!-- Horizontal line behind circles -->
      <div style="position:absolute; top:50%; left:0; width:100%; height:4px; background:#cfe2ff; z-index:0;"></div>

      <!-- Timeline Item -->
      <div style="position:relative; z-index:1; width:150px; text-align:center; transition:transform 0.3s;">
        <div style="background:#0d6efd; color:#fff; width:60px; height:60px; line-height:60px; border-radius:50%; margin:0 auto 10px; font-weight:bold; font-size:1.1rem; transition: all 0.3s;"
             onmouseover="this.style.transform='scale(1.2)'; this.style.boxShadow='0 0 15px rgba(0,0,0,0.3)';"
             onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">2015</div>
        <h5 style="font-size:1rem; margin-bottom:5px; text-decoration:none;">Idea Started</h5>
        <p style="font-size:0.85rem; color:#555; text-decoration:none;">The journey began with a vision to transform labs.</p>
      </div>

      <div style="position:relative; z-index:1; width:150px; text-align:center; transition:transform 0.3s;">
        <div style="background:#0d6efd; color:#fff; width:60px; height:60px; line-height:60px; border-radius:50%; margin:0 auto 10px; font-weight:bold; font-size:1.1rem; transition: all 0.3s;"
             onmouseover="this.style.transform='scale(1.2)'; this.style.boxShadow='0 0 15px rgba(0,0,0,0.3)';"
             onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">2018</div>
        <h5 style="font-size:1rem; margin-bottom:5px; text-decoration:none;">First Prototype</h5>
        <p style="font-size:0.85rem; color:#555; text-decoration:none;">Initial testing of lab automation technology.</p>
      </div>

      <div style="position:relative; z-index:1; width:150px; text-align:center; transition:transform 0.3s;">
        <div style="background:#0d6efd; color:#fff; width:60px; height:60px; line-height:60px; border-radius:50%; margin:0 auto 10px; font-weight:bold; font-size:1.1rem; transition: all 0.3s;"
             onmouseover="this.style.transform='scale(1.2)'; this.style.boxShadow='0 0 15px rgba(0,0,0,0.3)';"
             onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">2020</div>
        <h5 style="font-size:1rem; margin-bottom:5px; text-decoration:none;">Partnered with Labs</h5>
        <p style="font-size:0.85rem; color:#555; text-decoration:none;">Collaborations started with leading laboratories.</p>
      </div>

      <div style="position:relative; z-index:1; width:150px; text-align:center; transition:transform 0.3s;">
        <div style="background:#0d6efd; color:#fff; width:60px; height:60px; line-height:60px; border-radius:50%; margin:0 auto 10px; font-weight:bold; font-size:1.1rem; transition: all 0.3s;"
             onmouseover="this.style.transform='scale(1.2)'; this.style.boxShadow='0 0 15px rgba(0,0,0,0.3)';"
             onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">2023</div>
        <h5 style="font-size:1rem; margin-bottom:5px; text-decoration:none;">AI Integration</h5>
        <p style="font-size:0.85rem; color:#555; text-decoration:none;">Advanced AI systems implemented in labs.</p>
      </div>

      <div style="position:relative; z-index:1; width:150px; text-align:center; transition:transform 0.3s;">
        <div style="background:#0d6efd; color:#fff; width:60px; height:60px; line-height:60px; border-radius:50%; margin:0 auto 10px; font-weight:bold; font-size:1.1rem; transition: all 0.3s;"
             onmouseover="this.style.transform='scale(1.2)'; this.style.boxShadow='0 0 15px rgba(0,0,0,0.3)';"
             onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">2025</div>
        <h5 style="font-size:1rem; margin-bottom:5px; text-decoration:none;">Global Expansion</h5>
        <p style="font-size:0.85rem; color:#555; text-decoration:none;">Lab Automation reaches international markets.</p>
      </div>

      <div style="position:relative; z-index:1; width:150px; text-align:center; transition:transform 0.3s;">
        <div style="background:#0d6efd; color:#fff; width:60px; height:60px; line-height:60px; border-radius:50%; margin:0 auto 10px; font-weight:bold; font-size:1.1rem; transition: all 0.3s;"
             onmouseover="this.style.transform='scale(1.2)'; this.style.boxShadow='0 0 15px rgba(0,0,0,0.3)';"
             onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='none';">2026</div>
        <h5 style="font-size:1rem; margin-bottom:5px; text-decoration:none;">Future Vision</h5>
        <p style="font-size:0.85rem; color:#555; text-decoration:none;">Continuous innovation shaping next-gen labs.</p>
      </div>

    </div>
  </div>
</section>


  <!-- Testimonials Section -->
  <section id="testimonials" class="testimonials section">
    <div class="container section-title" data-aos="fade-up">
      <p>Client Feedback</p>
      <h2>Testimonials</h2>
    </div>
    <div class="container" data-aos="fade-up">
      <div class="row justify-content-center">
        <div class="col-lg-7">
          <div class="swiper init-swiper">
            <script type="application/json" class="swiper-config">
            {
              "loop": true, "speed": 600,
              "autoplay": { "delay": 4000 },
              "slidesPerView": "auto",
              "pagination": { "el": ".swiper-pagination", "clickable": true }
            }
            </script>
            <div class="swiper-wrapper">
              @foreach([
                'Dr. Faizan|“Lab automation transformed our testing accuracy.”',
                'Hina Tariq|“Error-free workflow and excellent support.”',
                'Imran Shah|“Innovative solutions, highly recommended.”'
              ] as $testimony)
              @php list($name, $text) = explode('|', $testimony) @endphp
              <div class="swiper-slide text-center">
                <figure class="img-wrap">
                  <img src="{{ asset('img/testimonials/' . Str::slug($name, '_') . '.jpg') }}" alt="{{ $name }}" class="img-fluid rounded-circle mb-3">
                </figure>
                <h3 class="name">{{ $name }}</h3>
                <blockquote><p>{{ $text }}</p></blockquote>
              </div>
              @endforeach
            </div>
            <div class="swiper-pagination"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

</main>
@endsection
