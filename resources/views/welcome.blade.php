<x-guest-layout>

      <!-- Hero Section -->
    <section id="hero" class="hero section">

      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="fade-up">
            <h1>Detect Plagiarism in Seconds</h1>
            <p>Ensure Originality with this Fast & Accurate Tool</p>
            <div class="d-flex">
              <a href="{{ route('check-plagiarism') }}" class="btn-get-started">Get Started</a>
            </div>
          </div>
          <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out" data-aos-delay="100">
            <img src="{{ asset('assets/img/hero-img.png') }}" class="img-fluid animated" alt="Plagiarism detection illustration">
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->
    <!-- Header Search Panel --> 


    <!-- Featured Services Section -->
    <section id="featured-services" class="featured-services section">

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-activity icon"></i></div>
              <h4><a href="{{ route('check-plagiarism') }}" class="stretched-link">Fast & Accurate Results</a></h4>
              <p>Get detailed similarity reports in seconds with highlighted word-level differences.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-bounding-box-circles icon"></i></div>
              <h4><a href="{{ route('check-plagiarism') }}" class="stretched-link">User-Friendly Interface</a></h4>
              <p>Simple and intuitive design – no technical skills needed.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 d-flex" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative">
              <div class="icon"><i class="bi bi-file-earmark-text icon"></i></div>
              <h4><a href="{{ route('check-plagiarism') }}" class="stretched-link">Multi-Format Support</a></h4>
              <p>Paste text directly or upload TXT, PDF, and DOCX files for instant comparison.</p>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>

    </section><!-- /Featured Services Section -->


      <!-- Services Section -->
    <section id="services" class="services section light-background">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <span>Who It’s For</span>
        <h2>Who It’s For</h2>
        <p>Our plagiarism checker is trusted by students, educators, writers, and professionals
                                 to ensure originality and integrity in every piece of content.</p>
      </div><!-- End Section Title -->

      <div class="container">

        <div class="row gy-4">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-activity"></i>
              </div>
              <a href="{{ route('check-plagiarism') }}" class="stretched-link">
                <h3>Students</h3>
              </a>
              <p>Verify assignments, term papers, and project reports before submission to prevent accidental plagiarism and strengthen academic integrity.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-broadcast"></i>
              </div>
              <a href="{{ route('check-plagiarism') }}" class="stretched-link">
                <h3>Writers & Professionals</h3>
              </a>
              <p>Ensure your essays, research papers, and assignments are 100% original before
                                    submission. Avoid accidental plagiarism with detailed similarity reports.</p>
            </div>
          </div><!-- End Service Item -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="service-item position-relative">
              <div class="icon">
                <i class="bi bi-easel"></i>
              </div>
              <a href="{{ route('check-plagiarism') }}" class="stretched-link">
                <h3>Content Creators</h3>
              </a>
              <p>Copywriters, and business professionals use our tool to verify content
                                    uniqueness before publishing or sharing it with clients and stakeholders.</p>
            </div>
          </div><!-- End Service Item -->

        </div>

      </div>

    </section><!-- /Services Section -->


</x-guest-layout>
