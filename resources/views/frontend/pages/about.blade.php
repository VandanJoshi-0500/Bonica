@extends('frontend.layouts.main')
@section('content')
    <!-- MAIN STARTS -->
    <main>
        {{-- <div class="container-fluid p-0">
            <div class="overlay-container">
                <img src="{{ url('frontend/images/breadcrumps-bg.png') }}" alt="Image" class="img-fluid breadcrumb-img">
                <div class="overlay-text">
                    <h1 class="text-outline text-uppercase outline-text breadcrumps-title">About Us</h1>
                    <p class='breadcrump-link'>Home / About Us</p>
                </div>
            </div>
        </div> --}}


        <!-- Breadcrumps STARTS -->
        @php
            $segments = Request::segments();
            $breadcrumb = '<a href="' . url('/') . '">Home</a>';

            $path = '';
            foreach ($segments as $index => $segment) {
                $path .= '/' . $segment;
                $segmentName = ucwords(str_replace('-', ' ', $segment));
                // $breadcrumb .= ' / <a href="' . url($path) . '">' . $segmentName . '</a>';

                // to make last segment plain text/ not clickable
                if ($index === count($segments) - 1) {
                    // Last segment: plain text (not a link)
                    $breadcrumb .= ' / ' . $segmentName;
                } else {
                    // All others: clickable
                    $breadcrumb .= ' / <a href="' . url($path) . '">' . $segmentName . '</a>';
                }
            }
        @endphp

        <div class="container-fluid p-0 m-0">
            <div class="overlay-container">
                {{-- <img src="{{ url('frontend/images/breadcrumps-bg.png') }}" alt="Image" class="img-fluid breadcrumb-img"> --}}

                @php
                    $imageExists = false;

                    if ($aboutbreadcrumbimage) {
                        if ($aboutbreadcrumbimage->image_type == 1 && !empty($aboutbreadcrumbimage->image)) {
                            // Check if image file exists in public/banners
                            $imagePath = public_path('banners/' . $aboutbreadcrumbimage->image);
                            if (file_exists($imagePath)) {
                                $imageExists = true;
                                $imageUrl = asset('public/banners/' . $aboutbreadcrumbimage->image);
                            }
                        } elseif (!empty($aboutbreadcrumbimage->image)) {
                            // If image_type != 1, assume it's a full URL
                            $imageExists = true;
                            $imageUrl = $aboutbreadcrumbimage->image;
                        }
                    }
                @endphp
                @if ($imageExists)
                    <img src="{{ $imageUrl }}" class="img-fluid breadcrumb-img">
                @else
                    <img src="{{ asset('frontend/images/breadcrumps-bg.png') }}" class="img-fluid breadcrumb-img">
                @endif
            </div>
        </div>

        <div class="textbreadcrump">
            {{-- <h1 class="text-outline text-uppercase outline-text breadcrumps-title">
                {{ end($segments) ? ucwords(str_replace('-', ' ', end($segments))) : 'Home' }}
            </h1> --}}
            <p class='breadcrump-link'>{!! $breadcrumb !!}</p>
        </div>
        <!-- Breadcrumps ENDS -->


        <!-- ABOUT US STARTS -->
        <section class="container-fluid about-us-section d-flex align-items-center justify-content-center pt-5 flex-column">
            <div class="container row d-flex align-items-center justify-content-between">
                <div class="col-md-4 about-us-left-img d-flex align-items-start justify-content-start">
                    <img src="{{ url('frontend/images/about-us/about-us-main.png') }}" class="img-fluid" alt="">
                </div>
                <div class="col-md-8">
                    <div class="row d-flex align-items-end justify-content-center">
                        <div class="col-md-8">
                            <p class="text-uppercase about-us-sub-title">About us</p>
                            <h1 class="about-us-content-title">
                                <span> Bonica Jewels </span>- Crafting Timeless Elegance with Passion and Precision
                            </h1>
                        </div>
                        <div class="col-md-4 about-us-content-img">
                            <img src="{{ url('frontend/images/about-us/about-us-sub.png') }}" alt=""
                                class="img-fluid">
                        </div>
                        <div class="col-md-12 mt-3">
                            <p class="about-us-content">At Bonica Jewels, we believe jewelry is more than an
                                accessory—it's a symbol of elegance and timeless beauty. Our collection of rings,
                                earrings, pendants, necklaces, bracelets, and findings is crafted with passion and
                                precision, ensuring sophistication and charm in every piece. Celebrate life’s precious
                                moments with Bonica Jewels.</p>
                        </div>
                        <div class="col-md-12 row counters-main-container">
                            <div class="col-md-3 counter-item">
                                <p class="about-counter-numbers" data-target="15">0</p>
                                <p>All over world</p>
                            </div>
                            <div class="col-md-3 counter-item ">
                                <p class="about-counter-numbers" data-target="250">0</p>
                                <p>Product Available</p>
                            </div>
                            <div class="col-md-3 counter-item ">
                                <p class="about-counter-numbers" data-target="2000">0</p>
                                <p>Product Reviews</p>
                            </div>
                            <div class="col-md-3 counter-item ">
                                <p class="about-counter-numbers" data-target="100000">0</p>
                                <p>Happy Customers</p>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <p class="about-us-sub-description w-100">Bonica Jewels crafts timeless elegance with
                                exquisite designs and unmatched craftsmanship.</p>
                        </div>
                    </div>

                </div>
            </div>

            <div class="container passionately-content-section d-flex align-items-center justify-content-center ">
                <h2 class="text-center passionately-img">I am passionately <img
                        src="{{ url('frontend/images/about-us/about-us-img-1.png') }}" alt=""> dedicated to crafting
                    timeless elegance and capturing the essence <img
                        src="{{ url('frontend/images/about-us/about-us-img-2.png') }}" alt=""> of individual
                    stories. Our <img src="{{ url('frontend/images/about-us/about-us-img-3.png') }}" alt=""> brand
                    is not just about adornment</h2>
            </div>

            <div class="container-fluid row service-box-container">
                <div class="col-md-3 service-box border-end border-dark">
                    <div class="service-box-icon-section d-flex align-items-end justify-content-between">
                        <p>100</p>
                        <img src="{{ url('frontend/images/about-us/service-icon-1.png') }}" alt="">
                    </div>
                    <div class="service-box-title">
                        <h4>
                            Happy Customers
                        </h4>
                        <p class="service-box-content">
                            Where Elegance Finds Its Extraordinary Artistry
                            Who Crave a One-of-a-Kind Sparkle.
                        </p>
                    </div>
                </div>
                <div class="col-md-3 service-box border-end border-dark">
                    <div class="service-box-icon-section d-flex align-items-end justify-content-between">
                        <p>100</p>
                        <img src="{{ url('frontend/images/about-us/service-icon-2.png') }}" alt="">
                    </div>
                    <div class="service-box-title">
                        <h4>
                            Happy Customers
                        </h4>
                        <p class="service-box-content">
                            Where Elegance Finds Its Extraordinary Artistry
                            Who Crave a One-of-a-Kind Sparkle.
                        </p>
                    </div>
                </div>
                <div class="col-md-3 service-box border-end border-dark">
                    <div class="service-box-icon-section d-flex align-items-end justify-content-between">
                        <p>100</p>
                        <img src="{{ url('frontend/images/about-us/service-icon-3.png') }}" alt="">
                    </div>
                    <div class="service-box-title">
                        <h4>
                            Happy Customers
                        </h4>
                        <p class="service-box-content">
                            Where Elegance Finds Its Extraordinary Artistry
                            Who Crave a One-of-a-Kind Sparkle.
                        </p>
                    </div>
                </div>
                <div class="col-md-3 service-box">
                    <div class="service-box-icon-section d-flex align-items-end justify-content-between">
                        <p>100</p>
                        <img src="{{ url('frontend/images/about-us/service-icon-4.png') }}" alt="">
                    </div>
                    <div class="service-box-title">
                        <h4>
                            Happy Customers
                        </h4>
                        <p class="service-box-content">
                            Where Elegance Finds Its Extraordinary Artistry
                            Who Crave a One-of-a-Kind Sparkle.
                        </p>
                    </div>
                </div>
            </div>

        </section>
        <!-- ABOUT US ENDS -->

        <!-- ADD SIDEBAR STARTS -->
        <div class="add-slider container-fluid mb-5">
            <div class="d-flex align-items-center justify-content-center gap-5 add-animation-slider">
                <h2 class="add-slider-text">Lorem Ipsum is simply dummy text of the printing</h2>
                <img src="{{ url('frontend/images/add-slider-image.png') }}" alt="" width="60" height="60">
                <h2 class="add-slider-text">Lorem Ipsum is simply dummy text of the printing</h2>
                <img src="{{ url('frontend/images/add-slider-image.png') }}" alt="" width="60" height="60">
                <h2 class="add-slider-text">Lorem Ipsum is simply dummy text of the printing</h2>
            </div>
        </div>
        <!-- ADD SIDEBAR ENDS -->


        <!-- TESTIMONIALS STARTS -->
        <div class="container-fluid d-flex align-items-center justify-content-center mb-5">
            <div class="container row d-flex align-items-center justify-content-between">
                <div class="col-md-6 ">
                    <p class="text-uppercase testimonial-text">testimonial</p>
                    <h1 class="testimonial-text">What People says</h1>
                    <div class="testimonial-items">
                        <div class="testimonials-container d-flex flex-column gap-3 mt-5">
                            <div class="">
                                <img src="{{ url('frontend/images/testimonial-icon-1.png') }}" alt="">
                            </div>
                            <div class="testimonial-content">
                                <p>Bonica Jewels offers exquisite craftsmanship and stunning designs. Every piece is
                                    elegant, timeless, and beautifully made. I highly recommend them for anyone who
                                    loves
                                    fine jewelry!</p>
                            </div>
                            <div class="d-flex align-items-center justify-content-end">
                                <img src="{{ url('frontend/images/testimonial-icon-2.png') }}" alt="">
                            </div>
                            <div class="testimonial-user-detail d-flex flex-column gap-3">
                                <img src="{{ url('frontend/images/testimonials-user-img.png') }}" alt="">
                                <p>- Sophia Reynolds <span class="testimonial-user-text ">Fashion Consultant</span></p>
                            </div>
                        </div>
                        <div class="testimonials-container d-flex flex-column gap-3 mt-5">
                            <div class="">
                                <img src="{{ url('frontend/images/testimonial-icon-1.png') }}" alt="">
                            </div>
                            <div class="testimonial-content">
                                <p>Bonica Jewels offers exquisite craftsmanship and stunning designs. Every piece is
                                    elegant, timeless, and beautifully made. I highly recommend them for anyone who
                                    loves
                                    fine jewelry!</p>
                            </div>
                            <div class="d-flex align-items-center justify-content-end">
                                <img src="{{ url('frontend/images/testimonial-icon-2.png') }}" alt="">
                            </div>
                            <div class="testimonial-user-detail d-flex flex-column gap-3">
                                <img src="{{ url('frontend/images/testimonials-user-img.png') }}" alt="">
                                <p>- Sophia Reynolds <span class="testimonial-user-text ">Fashion Consultant</span></p>
                            </div>
                        </div>
                        <div class="testimonials-container d-flex flex-column gap-3 mt-5">
                            <div class="">
                                <img src="{{ url('frontend/images/testimonial-icon-1.png') }}" alt="">
                            </div>
                            <div class="testimonial-content">
                                <p>Bonica Jewels offers exquisite craftsmanship and stunning designs. Every piece is
                                    elegant, timeless, and beautifully made. I highly recommend them for anyone who
                                    loves
                                    fine jewelry!</p>
                            </div>
                            <div class="d-flex align-items-center justify-content-end">
                                <img src="{{ url('frontend/images/testimonial-icon-2.png') }}" alt="">
                            </div>
                            <div class="testimonial-user-detail d-flex flex-column gap-3">
                                <img src="{{ url('frontend/images/testimonials-user-img.png') }}" alt="">
                                <p>- Sophia Reynolds <span class="testimonial-user-text ">Fashion Consultant</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-5 d-flex align-items-center justify-content-end testimonial-right-img">
                    <img src="{{ url('frontend/images/testimonial-img.png') }}" alt="">
                </div>
            </div>
        </div>
        <!-- TESTIMONIALS ENDS -->

    </main>
    <!-- MAIN ENDS -->
@endsection


@section('script')
    <script>
        const counters = document.querySelectorAll('.about-counter-numbers');
        const duration = 2000; // duration in ms

        counters.forEach(counter => {
            const target = +counter.getAttribute('data-target');
            const startTime = performance.now();

            function updateCounter(currentTime) {
                const elapsed = currentTime - startTime;
                const progress = Math.min(elapsed / duration, 1); // clamp between 0 and 1
                const value = Math.floor(progress * target);

                counter.innerText = value;

                if (progress < 1) {
                    requestAnimationFrame(updateCounter);
                } else {
                    // Format the final value nicely with K/M if needed
                    let formatted = target;
                    if (target >= 1_000_000) {
                        formatted = (target / 1_000_000).toFixed(1) + 'M';
                    } else if (target >= 1_000) {
                        formatted = (target / 1_000).toFixed(target >= 10_000 ? 0 : 1) + 'K';
                    }
                    counter.innerText = formatted + '+';
                }
            }

            requestAnimationFrame(updateCounter);
        });
    </script>
@endsection
