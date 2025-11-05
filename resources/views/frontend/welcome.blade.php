@extends('frontend.layouts.master')
<!-- home section start -->
<section id="home-section" class="hero">
    <div class="home-slider owl-carousel">
        @foreach ($slider as $sliders)
            <div class="slider-item">
                <div class="overlay"></div>
                <div class="container-fluid px-md-0">
                    <div class="row d-md-flex no-gutters slider-text align-items-end justify-content-end"
                        data-scrollax-parent="true">
                        <div class="one-third order-md-last img"
                            style="background-image:url({{ asset('frontend/images/bg_1.jpg') }});">
                            <div class="overlay"></div>
                            <div class="overlay-1"></div>
                        </div>
                        <div class="one-forth d-flex  align-items-center ftco-animate"
                            data-scrollax=" properties: { translateY: '70%' }">
                            <div class="text">
                                <span class="subheading">{{ $sliders['name'] }}</span>
                                <h1 class="mb-4 mt-3">{{ $sliders['desc'] }}</h1>
                                <p>
                                    <a href="#contact" class="btn btn-primary">
                                        Hire me
                                    </a>
                                    <a href="{{ asset('frontend/images/about.jpg') }}" class="btn cv-btn"
                                        download="about.jpg" target="blank">
                                        Download CV
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>
<!-- end home section  -->

<!-- About Section -->
<section id="about" class="about section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>About</h2>
        <p>I am a passionate web developer with experience in building responsive and user-friendly web applications. 
            Skilled in HTML, CSS, JavaScript, PHP, and Laravel, I enjoy turning complex problems into simple, 
            elegant solutions. I am committed to writing clean, maintainable code and continuously learning new 
            technologies to stay ahead in the ever-evolving web development landscape.</p>
    </div>

    <div class="container">
        @foreach($about as $abouts)
        <div class="row gy-4 justify-content-center">

            <!-- Image with animation -->
            <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="100">
                <img src="{{asset('images/about/' .$abouts['image']) }}" class="img-fluid rounded shadow" alt="">
            </div>

            <!-- Content with animation -->
            <div class="col-lg-8 content" data-aos="fade-left" data-aos-delay="200">
                <h2>UI/UX Designer &amp; Web Developer.</h2>
                <p class="fst-italic py-3" data-aos="fade-up" data-aos-delay="300">
                    Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore
                    et dolore
                    magna aliqua.
                </p>

                <div class="row">
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
                        <ul>
                            <li><i class="bi bi-chevron-right"></i> <strong>Name:</strong> <span>{{$abouts['name']}}</span>
                            </li>
                            <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong>
                                <span>{{$abouts['email']}}</span>
                            </li>
                             <li><i class="bi bi-chevron-right"></i> <strong>Phone:</strong> <span>{{$abouts['phone']}}</span>
                            </li>
                           
                            <li><i class="bi bi-chevron-right"></i> <strong>Website:</strong>
                                <span>{{$abouts['website']}}</span>
                            </li>
                           
                           
                        </ul>
                    </div>
                    <div class="col-lg-6" data-aos="fade-up" data-aos-delay="500">
                        <ul>
                            <li><i class="bi bi-chevron-right"></i> <strong>Age:</strong> <span>{{$abouts['age']}}</span></li>
                            <li><i class="bi bi-chevron-right"></i> <strong>Education:</strong> <span>{{$abouts['education']}}</span></li>
                             <li><i class="bi bi-chevron-right"></i> <strong>Address:</strong> <span>{{$abouts['address']}}</span> </li>
                            <li><i class="bi bi-chevron-right"></i> <strong>Freelance:</strong> <span>{{$abouts['freelance']}}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <p class="py-3" data-aos="fade-up" data-aos-delay="600">
                    {{$abouts['desc']}}
                </p>
            </div>
        </div>
        @endforeach
    </div>

</section><!-- /About Section -->




<!-- Stats Section -->
<section id="stats" class="stats section">

    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

            <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                <i class="bi bi-emoji-smile"></i>
                <div class="stats-item">
                    <span data-purecounter-start="0" data-purecounter-end="232" data-purecounter-duration="1"
                        class="purecounter"></span>
                    <p>Happy Clients</p>
                </div>
            </div><!-- End Stats Item -->

            <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                <i class="bi bi-journal-richtext"></i>
                <div class="stats-item">
                    <span data-purecounter-start="0" data-purecounter-end="521" data-purecounter-duration="1"
                        class="purecounter"></span>
                    <p>Projects</p>
                </div>
            </div><!-- End Stats Item -->

            <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                <i class="bi bi-headset"></i>
                <div class="stats-item">
                    <span data-purecounter-start="0" data-purecounter-end="1463" data-purecounter-duration="1"
                        class="purecounter"></span>
                    <p>Hours Of Support</p>
                </div>
            </div><!-- End Stats Item -->

            <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                <i class="bi bi-people"></i>
                <div class="stats-item">
                    <span data-purecounter-start="0" data-purecounter-end="15" data-purecounter-duration="1"
                        class="purecounter"></span>
                    <p>Hard Workers</p>
                </div>
            </div><!-- End Stats Item -->

        </div>

    </div>

</section>
<!-- /Stats Section -->

<!-- Services Section -->
<section id="services" class="services section">
    <!-- Section Title -->
    <div class="container section-title">
        <h2>Services</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">
        <div class="row g-4">
            @foreach ($service as $serv)
                <!-- Each service in its own column -->
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-item">
                        <div class="image">
                            <img src="{{ asset('images/service/' . $serv['image']) }}" alt="">
                        </div>
                        <h3>{{ $serv->name }}</h3>
                        <p>{{ $serv->desc }}</p>
                        <div class="card-links">
                            <a href="#" class="link-item">
                                Learn More
                                <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
<!-- /Services Section -->

<!-- Portfolio Section -->
<section id="portfolio" class="portfolio section">

    <!-- Section Title -->
    <div class="container section-title my-5" data-aos="fade-up" data-aos-delay="100">
        <h2>Portfolio</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
    </div><!-- End Section Title -->

    <div class="container-fluid" data-aos="fade-up" data-aos-delay="200">
        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

            <!-- Portfolio Filters -->
            <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="300">
                <li data-filter="*" class="filter-active">
                    <i class="bi bi-grid-3x3"></i> All Projects
                </li>
                <li data-filter=".filter-ui">UI/UX</li>
                <li data-filter=".filter-development">Development</li>
                <li data-filter=".filter-photography">Photography</li>
                <li data-filter=".filter-marketing">Marketing</li>
            </ul>

            <!-- Portfolio Items -->
            <div class="row g-4 isotope-container">
                @foreach ($project as $pro)
                    <div class="col-xl-3 col-lg-3 col-md-6 portfolio-item isotope-item filter-ui" 
                         data-aos="fade-up" 
                         data-aos-delay="{{ $loop->index * 100 }}">
                        <article class="portfolio-entry position-relative">
                            <figure class="entry-image position-relative">
                                <img src="{{ asset('images/project/' . $pro->image) }}" 
                                     class="img-fluid" 
                                     alt="{{ $pro->title }}" 
                                     loading="lazy">

                                <div class="entry-overlay">
                                    <div class="overlay-content">
                                        <div class="entry-meta">{{ $pro->name }}</div>
                                        <h3 class="entry-title">{{ $pro->title }}</h3>
                                        <div class="entry-links">
                                            <a href="{{ asset('images/project/' . $pro->image) }}"
                                               class="glightbox" 
                                               data-gallery="portfolio-gallery"
                                               data-glightbox="title: {{ $pro->title }}; description: {{ $pro->description ?? '' }}">
                                                <i class="bi bi-arrows-angle-expand"></i>
                                            </a>
                                            <a href="">
                                                <i class="bi bi-arrow-right"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </figure>
                        </article>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</section>
<!-- /Portfolio Section -->





<!-- Testimonials Section -->
<section id="Testimonials" class="testimonials section">
    <div class="container section-title" data-aos="fade-up">
        <h2>Testimonials</h2>
        <p>Their expertise in UI/UX design helped us transform our digital presence and improve user engagement.</p>
    </div>

    <div class="container-fluid bg-body-tertiary py-3" data-aos="fade-up" data-aos-delay="200">
        <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-inner">
                @foreach ($test as $index => $tests)
                    <div class="carousel-item {{ $index == 0 ? 'active' : '' }}" data-aos="fade-up"
                        data-aos-delay="{{ 300 + $index * 200 }}">
                        <div class="card shadow-sm rounded-3">
                            <div class="quotes display-2 text-body-tertiary">
                                <i class="bi bi-quote"></i>
                            </div>
                            <div class="card-body">
                                <p class="card-text">{{ $tests['description'] }}</p>
                                <div class="d-flex align-items-center pt-2">
                                    <img src="{{ asset('images/testimonial/' . $tests['image']) }}"
                                        class="rounded-circle me-3" width="60" height="60"
                                        alt="{{ $tests['name'] }}">
                                    <div>
                                        <h5 class="card-title fw-bold">{{ $tests['name'] }}</h5>
                                        <span class="text-secondary">{{ $tests['company'] }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel"
                data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel"
                data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    </div>
</section>

<!-- /Testimonial Section -->


<!-- Contact Section -->
<section id="contact" class="contact section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
        <p>Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit</p>
    </div>

    <div class="container" data-aos="fade-up" data-aos-delay="100">

        <!-- Contact Info -->
        <div class="info-wrap row gy-5">
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                <div class="info-item d-flex align-items-center">
                    <i class="bi bi-geo-alt flex-shrink-0"></i>
                    <div>
                        <h3>Address</h3>
                        <p>A108 Adam Street, New York, NY 535022</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
                <div class="info-item d-flex align-items-center">
                    <i class="bi bi-telephone flex-shrink-0"></i>
                    <div>
                        <h3>Call Us</h3>
                        <p>+1 5589 55488 55</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="400">
                <div class="info-item d-flex align-items-center">
                    <i class="bi bi-envelope flex-shrink-0"></i>
                    <div>
                        <h3>Email Us</h3>
                        <p>info@example.com</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form -->
        <form action="{{ route('contact.store') }}" method="post" class="php-email-form mt-5" data-aos="fade-up"
            data-aos-delay="500">
            @csrf
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <div class="row gy-4">
                <div class="col-md-6" data-aos="fade-right" data-aos-delay="600">
                    <input type="text" name="name" class="form-control" placeholder="Your Name">
                </div>
                <div class="col-md-6" data-aos="fade-left" data-aos-delay="700">
                    <input type="email" class="form-control" name="email" placeholder="Your Email">
                </div>
                <div class="col-md-12" data-aos="fade-up" data-aos-delay="800">
                    <input type="text" class="form-control" name="subject" placeholder="Subject">
                </div>
                <div class="col-md-12" data-aos="fade-up" data-aos-delay="900">
                    <textarea class="form-control" name="message" placeholder="Message"></textarea>
                </div>
                <div class="col-md-12 text-center" data-aos="zoom-in" data-aos-delay="1000">
                    <button type="submit" class="btn btn-success">Send Message</button>
                </div>
            </div>
        </form>
    </div>
</section>
