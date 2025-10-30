@extends('frontend.layouts.main')
@section('content')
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
            @php
                $imageExists = false;

                if ($contactbreadcrumbimage) {
                    if ($contactbreadcrumbimage->image_type == 1 && !empty($contactbreadcrumbimage->image)) {
                        // Check if image file exists in public/banners
                        $imagePath = public_path('banners/' . $contactbreadcrumbimage->image);
                        if (file_exists($imagePath)) {
                            $imageExists = true;
                            $imageUrl = asset('public/banners/' . $contactbreadcrumbimage->image);
                        }
                    } elseif (!empty($contactbreadcrumbimage->image)) {
                        // If image_type != 1, assume it's a full URL
                        $imageExists = true;
                        $imageUrl = $contactbreadcrumbimage->image;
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
        <p class='breadcrump-link'>{!! $breadcrumb !!}</p>
    </div>
    <!-- Breadcrumps ENDS -->

    <!-- MAIN STARTS -->
    <main>
        <div class="contact-form-success-msg">
            @if (session('submitted'))
                <div class="alert alert-success container" id="successMessage">
                    <p>{{ session('submitted') }}</p>
                </div>
            @endif
        </div>

        <div class="container-fluid d-flex align-items-center justify-content-center flex-column contact-us-main-container">
            <div class="container mt-5">
                <h1 class="testimonial-text text-dark">Let's connect with us</h1>
                <p class="text-dark contact-us-sub-description">Lorem Ipsum is simply dummy text of the printing and
                    typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when
                    an unknown printer took a galley of type and scrambled.</p>
            </div>
            <div class="container row d-flex align-items-start justify-content-between my-5">

                <!-- CONTACT-US LEFT SIDE -->
                <div class="contact-us-left-side col-md-5 ">
                    <div class="contact-us-text-icons-container d-flex align-items-center justify-content-start gap-3 py-4">
                        <div class="contact-us-icon">
                            {{-- <i class="fa-solid fa-location-crosshairs"></i> --}}
                            <i class="fa-solid fa-store"></i>
                        </div>
                        <div class="contact-us-details">
                            <h4>Visit Us</h4>
                            <div class="contact-us-number">
                                <a href="https://maps.app.goo.gl/mpsNqLoXay2Atdux8" target="_blank">104, Abhishree Avenue,
                                    Nehrunagar, Ahmedabad, India 380015</a>
                            </div>
                        </div>
                    </div>
                    <div class="contact-us-text-icons-container d-flex align-items-center justify-content-start gap-3 py-4">
                        <div class="contact-us-icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="contact-us-details">
                            <h4>Contact Support</h4>
                            <div class="contact-us-number">
                                <a href="#">info@bonica.com</a>
                            </div>
                        </div>
                    </div>

                    <div class="contact-us-text-icons-container d-flex align-items-center justify-content-start gap-3 py-4">
                        <div class="contact-us-icon">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div class="contact-us-details">
                            <h4>Timings</h4>
                            <div class="contact-us-number">
                                <p>Mon - Sat</p>
                                <p>10.00am - 5.00pm</p>
                                <p style="padding-top: 10px;">Sunday</p>
                                <p>11.00 - 4.00pm</p>
                            </div>
                        </div>
                    </div>

                    {{-- <div class="contact-us-text-icons-container d-flex align-items-center justify-content-start gap-3 py-4">
                        <div class="contact-us-icon">
                            <i class="fa-solid fa-globe"></i>
                        </div>
                        <div class="contact-us-details">
                            <h4>Website</h4>
                            <div class="contact-us-number">
                                <a href="{{ url('home') }}">www.bonicajewels.com</a>
                            </div>
                        </div>
                    </div> --}}

                    <!-- Action buttons -->
                    {{-- <div class="grid grid-cols-1 md:grid-cols-3 gap-4"> --}}
                    <div class="contact-us-tabs">
                        {{-- <a href="#" class="action-button">
                            <i class="fa-solid fa-globe"></i>
                            WhatsApp Us
                        </a> --}}
                        <a href="tel:+91-9726444567" class="action-button">
                            <i class="fa-solid fa-phone-volume"></i>
                            Call Us
                        </a>
                        <a href="#BookAppointment" class="action-button">
                            <i class="fa-regular fa-calendar"></i>
                            Booking Appointment
                        </a>
                    </div>
                </div>

                <!-- CONTACT-US RIGHT SIDE -->
                <div class="contact-us-right-side col-md-6">
                    <form action="{{ route('submit.contact.form') }}" method="post" enctype="multipart/form-data">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="firstname" class="form-label">First Name</label>
                                <input type="text" class="form-control" name="firstname" id="firstname"
                                    value="{{ old('firstname') }}" placeholder="" />
                                @if ($errors->has('firstname'))
                                    <span class="text-danger">{{ $errors->first('firstname') }}</span>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="lastName" class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="lastname" id="lastName"
                                    value="{{ old('lastname') }}" placeholder="" />
                                @if ($errors->has('lastname'))
                                    <span class="text-danger">{{ $errors->first('lastname') }}</span>
                                @endif
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" name="email" id="email"
                                    value="{{ old('email') }}" placeholder="" />
                                @if ($errors->has('email'))
                                    <span class="text-danger">{{ $errors->first('email') }}</span>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label for="number" class="form-label">Mobile Number</label>
                                <input type="tel" class="form-control" name="number" id="number"
                                    value="{{ old('number') }}" placeholder="" />
                                @if ($errors->has('number'))
                                    <span class="text-danger">{{ $errors->first('number') }}</span>
                                @endif
                            </div>
                        </div>

                        <!-- Message Textarea -->
                        <div class="mb-3">
                            <label for="message" class="form-label">Message</label>
                            <textarea type="text" class="form-control" name="message" id="message" value="{{ old('message') }}"
                                placeholder=""></textarea>
                            @if ($errors->has('message'))
                                <span class="text-danger">{{ $errors->first('message') }}</span>
                            @endif
                        </div>

                        <button type="submit" class="btn contact-us-submit-btn my-3">
                            Submit
                            <i class="fa-solid fa-arrow-right ms-3"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="contact-us-map container-fluid">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3672.0531558181847!2d72.54222437436752!3d23.02182041635807!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x395e85a3af333709%3A0xa7de6ea9491e5861!2sBonica%20Jewels!5e0!3m2!1sen!2sin!4v1751965799657!5m2!1sen!2sin"
                width="800" height="600" style="border:0;" allowfullscreen="" loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>

    </main>
    <!-- MAIN ENDS -->
@endsection

@section('script')
    <script>
        $('#reload').click(function() {
            $.ajax({
                type: 'GET',
                url: '{{ route('reload-captcha') }}',
                success: function(data) {
                    $(".captcha span").html(data.captcha);
                }
            });
        });
    </script>
@endsection
