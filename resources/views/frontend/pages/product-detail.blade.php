@extends('frontend.layouts.app')

@section('content')
    <!-- Breadcrumps STARTS -->
    {{-- <div class="container-fluid p-0 m-0">
        <div class="overlay-container">
            <img src="{{ url('frontend/images/breadcrumps-bg.png') }}" alt="Image" class="img-fluid">
<div class="overlay-text">
    <h1 class=" text-outline text-uppercase outline-text breadcrumps-title">Shop Products</h1>
    <p>Home / Shop Products</p>
</div>
</div>
</div> --}}
    @include('frontend.components.dynamic-breadcrumb')
    <!-- Breadcrumps ENDS -->

    <main>
        <!-- PRODUCTS DETAIL STARTS -->
        <div
            class="container-fluid d-flex align-items-center justify-content-center flex-column gap-3 product-detail-main-page-container">
            <div class="container row d-flex align-items-start justify-content-between my-4">
                <!-- PRODUCT PAGE LEFT SIDE -->
                <div class="product-detail-left-side col-md-6">

                    @php
                        $thumbnail = $product->thumbnail;
                        $galleryImages = json_decode($product->gallery_images ?? '[]', true);
                    @endphp

                    @php
                        $mainImage = $thumbnail
                            ? asset($thumbnail)
                            : (!empty($galleryImages)
                                ? asset($galleryImages[0])
                                : asset('products/default.jpg'));
                    @endphp

                    {{-- NEW CODE WITH ZOOM EFFECT START HERE --}}
                    <div class="container d-flex flex-column align-items-center product-detail-left-side-mobile">
                        <!-- Main Image -->
                        <div class="main-image-container mb-3">
                            <div class="main-image-wrapper" style="position: relative;">
                                <img id="main-image" src="{{ $mainImage }}" data-large="{{ $mainImage }}"
                                    alt="Main Product Image" class="zoomable-img" />
                                <div id="zoom-result" class="zoom-result"></div>
                            </div>
                        </div>

                        <!-- Thumbnails Below Main Image -->
                        <div class="gallery-container d-flex flex-row gap-2 align-items-center justify-content-center">

                            {{-- @foreach ($galleryImages as $img)
                            <div class="left-side-img">
                                <img src="{{ asset($img) }}" alt="Gallery Image" class="img-fluid"
                                    data-src="{{ asset($img) }}">
                            </div>
                        @endforeach --}}

                            @foreach ($galleryImages as $img)
                                @php
                                    $ext = strtolower(pathinfo($img, PATHINFO_EXTENSION));
                                    $isVideo = in_array($ext, ['mp4', 'webm', 'ogg']);
                                @endphp
                                <div class="left-side-img">
                                    @if ($isVideo)
                                        <video class="img-fluid gallery-video" data-src="{{ asset($img) }}"
                                            style="max-width:85px; height: 85px; object-fit: contain">
                                            <source src="{{ asset($img) }}" type="video/{{ $ext }}">
                                            Your browser does not support the video tag.
                                        </video>
                                    @else
                                        <img src="{{ asset($img) }}" alt="Gallery Image" class="img-fluid"
                                            data-src="{{ asset($img) }}">
                                    @endif
                                </div>
                            @endforeach

                        </div>
                    </div>
                    {{-- NEW CODE WITH ZOOM EFFECT ENDS HERE --}}
                </div>

                <!-- PRODUCT PAGE RIGHT SIDE -->
                <div class="product-detail-right-side col-md-6">
                    <h1 class="testimonial-text">{{ $product->name }}</h1>
                    {{-- <p class="testimonial-text">₹ {{ $product->price }}</p> --}}
                    @if ($product->price > 0)
                        <p class="testimonial-text">₹ {{ $product->price }}</p>
                    @else
                        <p class="testimonial-text">Price Missing</p>
                    @endif

                    {{-- product description --}}
                    <div class="product-category-description">
                        @if (!blank($product->long_description))
                            {{-- <p><span class="product_long_description"> <strong>Description :</strong></span></p> --}}
                            <div class="description-content" id="fullDescription">
                                {!! $product->long_description !!}
                            </div>
                        @endif
                    </div>
                    <div class="product-detail-inquiry-btn my-5">
                        <a href="">make an inquiry <i class="fa-solid fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>

            <div class="container product-making-details row mb-5">
                <div class="product-detail-making-list text-start col-md-4">
                    <div class="d-flex align-items-start flex-column justify-content-center product-making-details-list">
                        <h4>Product Details</h4>

                        {{-- SKU --}}
                        @if ($product->sku)
                            <p>SKU: {{ $product->sku }}</p>
                        @else
                            <p>SKU: N/A</p>
                        @endif

                        {{-- Category --}}
                        @if ($product->categories)
                            <p>Category: {{ ucfirst($product->categories->name) }}</p>
                        @else
                            <p>Category: N/A</p>
                        @endif

                        {{-- Collection --}}
                        @if ($product->collections)
                            <p>Collection: {{ ucfirst($product->collections->name) }}</p>
                        @else
                            <p>Collection: N/A</p>
                        @endif

                        {{-- Occasion --}}
                        @if ($product->occassions)
                            <p>Occasion: {{ ucfirst($product->occassions->name) }}</p>
                        @else
                            <p>Occasion: N/A</p>
                        @endif

                        {{-- Gender --}}
                        @if ($product->genders)
                            <p>Gender: {{ ucfirst($product->genders->name) }}</p>
                        @else
                            <p>Gender: N/A</p>
                        @endif
                    </div>
                </div>
                <div class="product-detail-making-list text-start col-md-4 product-making-details-list-diamond">
                    <div class="d-flex align-items-start flex-column justify-content-center product-making-details-list ">
                        <h4>Diamond Details</h4>

                        {{-- Total Diamond --}}
                        @if ($product->no_of_diamond)
                            <p>Total Diamond: {{ $product->no_of_diamond }}</p>
                        @else
                            <p>Total Diamond: N/A</p>
                        @endif

                        {{-- Weight --}}
                        @if ($product->diamond_weight)
                            <p>Diamond Weight: {{ $product->diamond_weight }} Kt.</p>
                        @else
                            <p>Diamond Weight: N/A</p>
                        @endif

                        {{-- Cut --}}
                        @if ($product->diamond_cut)
                            <p>Cut: {{ $product->diamond_cut }}</p>
                        @else
                            <p>Cut: N/A</p>
                        @endif

                        {{-- Clarity --}}
                        @if ($product->diamond_clarity)
                            <p>Clarity: {{ $product->diamond_clarity }}</p>
                        @else
                            <p>Clarity: N/A</p>
                        @endif

                        {{-- Colour  --}}
                        @if ($product->color)
                            <p>Colour: {{ $product->color }}</p>
                        @else
                            <p>Colour: N/A</p>
                        @endif

                    </div>
                </div>
                <div class="product-detail-making-list text-start col-md-4">
                    <div class="d-flex align-items-start flex-column justify-content-center product-making-details-list">
                        <h4>Metal Details</h4>

                        {{-- Purity --}}
                        @if ($product->purities)
                            <p>Purity: {{ $product->purities->name }}</p>
                        @else
                            <p>Purity: N/A</p>
                        @endif

                        {{-- gold weight --}}
                        @if ($product->gold_weight)
                            <p>Gold Weight: {{ $product->gold_weight }} gm</p>
                        @else
                            <p>Gold Weight: N/A</p>
                        @endif

                        {{-- Gross weight --}}
                        @if ($product->gross_weight)
                            <p>Gross Weight: {{ $product->gross_weight }} gm</p>
                        @else
                            <p>Gross Weight: N/A</p>
                        @endif

                        {{-- Net weight --}}
                        @if ($product->net_weight)
                            <p>Net Weight: {{ $product->net_weight }} gm</p>
                        @else
                            <p>Net Weight: N/A</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <!-- PRODUCTS DETAIL ENDS -->
    </main>
    <!-- MAIN ENDS -->
@endsection

@section('script')
    <!-- Slick Slider JS -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/elevatezoom/3.0.8/jquery.elevatezoom.min.js"></script>


    <script>
        $(document).ready(function() {
            // Initialize slick with vertical scrolling
            $('.slick-thumbnail-slider').slick({
                vertical: true,
                slidesToShow: 5,
                slidesToScroll: 1,
                arrows: true,
                infinite: false,
                prevArrow: '<button class="slick-prev slick-arrow"><i class="fa fa-chevron-up"></i></button>',
                nextArrow: '<button class="slick-next slick-arrow"><i class="fa fa-chevron-down"></i></button>',
            });

            // Main image switch on thumbnail click
            $('.left-side-img img').on('click', function(e) {
                e.preventDefault();
                var newSrc = $(this).data('src');
                $('#main-image').attr('src', newSrc);

                $('.left-side-img').removeClass('active');
                $(this).closest('.left-side-img').addClass('active');
            });
        });
    </script>

    <script>
        $(document).ready(function() {
            $('.left-side-img img').on('click', function(e) {
                e.preventDefault();

                var newSrc = $(this).data('src');
                $('#main-image').attr('src', newSrc);

                $('.left-side-img').removeClass('active');
                $(this).closest('.left-side-img').addClass('active');
            });
        });
    </script>

    <script>
        $('.left-side-img img, .left-side-img video').on('click', function() {
            const newSrc = $(this).data('src');
            const ext = newSrc.split('.').pop().toLowerCase();
            const isVideo = ['mp4', 'webm', 'ogg'].includes(ext);

            if (isVideo) {
                $('#main-image').replaceWith(`
            <video id="main-image" class="zoomable-img" controls autoplay loop style="width: 100%;">
                <source src="${newSrc}" type="video/${ext}">
                Your browser does not support the video tag.
            </video>
        `);
                $('#zoom-result').hide(); // Disable zoom for video
            } else {
                $('#main-image').replaceWith(`
            <img id="main-image" src="${newSrc}" data-large="${newSrc}" alt="Main Product Image" class="zoomable-img" />
        `);
                $('#zoom-result').show(); // Re-enable zoom
            }
        });
    </script>

    <script>
        $(document).ready(function() {
            const scrollContainer = $('#galleryScroll');
            const scrollStep = 80; // Scroll 1 image height approx

            $('.up-arrow').on('click', function() {
                scrollContainer.animate({
                    scrollTop: scrollContainer.scrollTop() - scrollStep
                }, 200);
            });

            $('.down-arrow').on('click', function() {
                scrollContainer.animate({
                    scrollTop: scrollContainer.scrollTop() + scrollStep
                }, 200);
            });

            // Optional: Click-to-change-main image
            // $('.left-side-img img').on('click', function() {
            //     const newSrc = $(this).data('src');
            //     $('#main-image').attr('src', newSrc);
            // });
            function attachZoomEvents() {
                const zoomImg = document.getElementById("main-image");
                const zoomResult = document.getElementById("zoom-result");

                if (!zoomImg || zoomImg.tagName !== "IMG") {
                    zoomResult.style.display = "none"; // Hide if not an image
                    return;
                }

                zoomImg.addEventListener("mousemove", function(e) {
                    const bounds = this.getBoundingClientRect();
                    const x = e.pageX - bounds.left - window.scrollX;
                    const y = e.pageY - bounds.top - window.scrollY;

                    const xPercent = x / this.offsetWidth * 100;
                    const yPercent = y / this.offsetHeight * 100;

                    zoomResult.style.backgroundImage = `url('${this.dataset.large}')`;
                    zoomResult.style.backgroundPosition = `${xPercent}% ${yPercent}%`;
                    zoomResult.style.display = "block";
                });

                zoomImg.addEventListener("mouseleave", function() {
                    zoomResult.style.display = "none";
                });
            }

            $('.left-side-img img, .left-side-img video').on('click', function() {
                const newSrc = $(this).data('src');
                const ext = newSrc.split('.').pop().toLowerCase();
                const isVideo = ['mp4', 'webm', 'ogg'].includes(ext);

                if (isVideo) {
                    $('#main-image').replaceWith(`<video id="main-image" class="zoomable-img" controls autoplay loop style="width: 450px;height: 450px; object-fit: cover;">
                    <source src="${newSrc}" type="video/${ext}">
                        Your browser does not support the video tag. </video>`);
                    $('#zoom-result').hide(); // Hide zoom box for videos
                } else {
                    $('#main-image').replaceWith(`<img id="main-image" src="${newSrc}" data-large="${newSrc}" alt="Main Product Image" class="zoomable-img" />`);
                    $('#zoom-result').hide(); // Hide zoom until hover
                    attachZoomEvents(); // Reattach zoom to new image
                }
            });

        });
    </script>

    <script>
        $(document).ready(function() {
            const zoomImg = document.getElementById("main-image");
            const zoomResult = document.getElementById("zoom-result");

            zoomImg.addEventListener("mousemove", function(e) {
                const bounds = this.getBoundingClientRect();
                const x = e.pageX - bounds.left - window.scrollX;
                const y = e.pageY - bounds.top - window.scrollY;

                const xPercent = x / this.offsetWidth * 100;
                const yPercent = y / this.offsetHeight * 100;

                zoomResult.style.backgroundImage = `url('${this.dataset.large}')`;
                zoomResult.style.backgroundPosition = `${xPercent}% ${yPercent}%`;
                zoomResult.style.display = "block";
            });

            zoomImg.addEventListener("mouseleave", function() {
                zoomResult.style.display = "none";
            });

            // Update zoom image when thumbnails are clicked
            $('.left-side-img img').on('click', function() {
                const newSrc = $(this).data('src');
                $('#main-image').attr('src', newSrc);
                $('#main-image').attr('data-large', newSrc);
            });
        });
    </script>
@endsection
