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

                if ($blogbreadcrumbimage) {
                    if ($blogbreadcrumbimage->image_type == 1 && !empty($blogbreadcrumbimage->image)) {
                        // Check if image file exists in public/banners
                        $imagePath = public_path('banners/' . $blogbreadcrumbimage->image);
                        if (file_exists($imagePath)) {
                            $imageExists = true;
                            $imageUrl = asset('public/banners/' . $blogbreadcrumbimage->image);
                        }
                    } elseif (!empty($blogbreadcrumbimage->image)) {
                        // If image_type != 1, assume it's a full URL
                        $imageExists = true;
                        $imageUrl = $blogbreadcrumbimage->image;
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





    <!-- MAIN STARTS -->
    <main>
        <div class="container-fluid d-flex align-items-center justify-content-center flex-column coming-soon-page">
            <img src="{{ url('frontend/images/coming-soon.png') }}" alt="" class="img-fluid">
        </div>
    </main>
    <!-- MAIN ENDS -->
@endsection
