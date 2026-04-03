@extends('layouts.app')

@section('content')
<main class="main">

  <!-- Page Title -->
  <div class="page-title light-background">
    <div class="container">
      <h1>Contact</h1>
      <nav class="breadcrumbs">
        <ol>
          <li><a href="{{ url('/') }}">Home</a></li>
          <li class="current">Contact</li>
        </ol>
      </nav>
    </div>
  </div>
  <!-- End Page Title -->

  <!-- Contact Section -->
  <section id="contact" class="contact section">
    <div class="container" data-aos="fade">

      <!-- Success Message -->
      @if(session('success'))
        <div class="alert alert-success mb-4">
          {{ session('success') }}
        </div>
      @endif

      <!-- Error Messages -->
      @if ($errors->any())
        <div class="alert alert-danger mb-4">
          <ul class="mb-0">
            @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="row gy-5 gx-lg-5">

        <!-- Contact Info -->
        <div class="col-lg-4">
          <div class="info">
            <h3>Get in touch</h3>
            <p>For any support regarding product testing, data entry, or record management, please reach out to the Lab Automation Team.</p>

            <div class="info-item d-flex">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h4>Location:</h4>
                <p>Testing & Quality Department, SRS Quality Track</p>
              </div>
            </div>

            <div class="info-item d-flex">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h4>Email:</h4>
                <p>support@srs-electrical.com</p>
              </div>
            </div>

            <div class="info-item d-flex">
              <i class="bi bi-phone flex-shrink-0"></i>
              <div>
                <h4>Call:</h4>
                <p>+1 5589 55488 55</p>
              </div>
            </div>

          </div>
        </div>

        <!-- Contact Form -->
        <div class="col-lg-8">
          <form action="{{ route('contact.send') }}" method="POST">
            @csrf

            <div class="row">
              <div class="col-md-6 form-group mb-3">
                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
              </div>
              <div class="col-md-6 form-group mb-3">
                <input type="email" class="form-control" name="email" placeholder="Your Email" required>
              </div>
            </div>

            <div class="form-group mb-3">
              <input type="text" class="form-control" name="subject" placeholder="Subject" required>
            </div>

            <div class="form-group mb-3">
              <textarea class="form-control" name="message" rows="5" placeholder="Message" required></textarea>
            </div>

            <div class="text-center">
              <button type="submit" class="btn btn-primary">Send Message</button>
            </div>

          </form>
        </div>
        <!-- End Contact Form -->

      </div>

    </div>
  </section>
  <!-- /Contact Section -->

</main>
@endsection
