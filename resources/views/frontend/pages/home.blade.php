@extends('frontend.layouts.main')
@section('content')

<!-- MAIN STARTS -->
<main>

    <!-- BANNER STARTS -->
    <div id="carouselExampleFade" class="carousel slide carousel-fade" data-bs-ride="carousel">

        <div class="carousel-inner">
            <div class="carousel-item active position-relative">
                {{-- 1st banner --}}

                {{-- <img src="{{url('frontend/images/banners/Slider.png')}}" class="d-block w-100" alt="...">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a> --}}

                @if ($mainbanner1)
                @if ($mainbanner1->image_type == 1)
                <img src="{{ asset('public/banners/' . $mainbanner1->image) }}" class="d-block w-100">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a>
                @else
                <img src="{{ $mainbanner1->image }}" class="d-block w-100">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a>
                @endif
                @else
                <img src="{{ URL::asset('frontend/images/banners/Slider.png') }}" class="d-block w-100">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a>
                @endif
            </div>

            {{-- 2nd banner --}}
            <div class="carousel-item position-relative">
                {{-- <img src="{{url('frontend/images/banners/Slider-1.png')}}" class="d-block w-100" alt="...">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a> --}}

                @if ($mainbanner2)
                @if ($mainbanner2->image_type == 1)
                <img src="{{ asset('public/banners/' . $mainbanner2->image) }}" class="d-block w-100">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a>
                @else
                <img src="{{ $mainbanner2->image }}" class="d-block w-100">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a>
                @endif
                @else
                <img src="{{ URL::asset('frontend/images/banners/Slider-1.png') }}" class="d-block w-100">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a>
                @endif
            </div>

            {{-- 3rd banner --}}
            <div class="carousel-item position-relative">
                {{-- <img src="{{url('frontend/images/banners/Slider.png')}}" class="d-block w-100" alt="...">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a> --}}

                @if ($mainbanner3)
                @if ($mainbanner3->image_type == 1)
                <img src="{{ asset('public/banners/' . $mainbanner3->image) }}" class="d-block w-100">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a>
                @else
                <img src="{{ $mainbanner3->image }}" class="d-block w-100">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a>
                @endif
                @else
                <img src="{{ URL::asset('frontend/images/banners/Slider.png') }}" class="d-block w-100">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a>
                @endif
            </div>

            {{-- 4th banner --}}
            <div class="carousel-item position-relative">
                {{-- <img src="{{url('frontend/images/banners/Slider.png')}}" class="d-block w-100" alt="...">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a> --}}

                @if ($mainbanner4)
                @if ($mainbanner4->image_type == 1)
                <img src="{{ asset('public/banners/' . $mainbanner4->image) }}" class="d-block w-100">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a>
                @else
                <img src="{{ $mainbanner4->image }}" class="d-block w-100">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a>
                @endif
                @else
                <img src="{{ URL::asset('frontend/images/banners/Slider.png') }}" class="d-block w-100">
                <a class="custom-button">know more <i class="fa-solid fa-arrow-right"></i></a>
                @endif
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleFade" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- BANNER ENDS -->

    <!-- PRODUCT CATEGORY SLIDER STARTS -->
    <div id="categoryCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="3000">
        <div class="carousel-inner">
            <div class="carousel-item active">
                <div class="row d-flex justify-content-center align-items-center bonica-products-list gap-0">
                    <div
                        class=" col-md-4 category-product d-flex flex-column align-items-center justify-content-center">
                        <a href="{{ route('viewcategory', ['slug' => 'rings']) }}">
                            <img src="{{url('frontend/images/category-products/category-product-4.png')}}" alt="Rings" class="img-fluid">
                        </a>
                        <p>Rings</p>
                    </div>
                    <div
                        class=" col-md-4 category-product d-flex flex-column align-items-center justify-content-center">
                        <a href="{{ route('viewcategory', ['slug' => 'necklace-set']) }}">
                            <img src="{{url('frontend/images/category-products/category-product-1.png')}}" alt="Necklaces"
                                class="img-fluid">
                        </a>
                        <p>Necklaces</p>
                    </div>
                    <div
                        class=" col-md-4 category-product d-flex flex-column align-items-center justify-content-center">
                        <a href="{{ route('viewcategory', ['slug' => 'bracelets']) }}">
                            <img src="{{url('frontend/images/category-products/category-product-2.png')}}" alt="Bracelets"
                                class="img-fluid">
                        </a>
                        <p>Bracelets</p>
                    </div>
                    <div
                        class=" col-md-4 category-product d-flex flex-column align-items-center justify-content-center">
                        <a href="{{ route('viewcategory', ['slug' => 'earrings']) }}">
                            <img src="{{url('frontend/images/category-products/category-product-3.png')}}" alt="Earrings" class="img-fluid">
                        </a>
                        <p>Earrings</p>
                    </div>
                    <div
                        class=" col-md-4 category-product d-flex flex-column align-items-center justify-content-center">
                        <a href="{{ route('viewcategory', ['slug' => 'bangles']) }}">
                            <img src="{{url('frontend/images/category-products/category-product-5.png')}}" alt="Bangles"
                                class="img-fluid">
                        </a>
                        <p>Bangles</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- Controls --}}
        <button class="carousel-control-prev" type="button" data-bs-target="#categoryCarousel" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#categoryCarousel" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
        </button>
    </div>
    <!-- PRODUCT CATEGORY SLIDER ENDS -->

    <!-- ADD STARTS -->
    <div class="add-main-container" data-aos="fade-in" data-aos-duration="3000">
        <div class="overlay-container">
            {{-- <img src="{{url('frontend/images/add-image.png')}}" alt="Background Image" class="img-fluid"> --}}

            @if ($secondarybanner)
                @if ($secondarybanner->image_type == 1)
                <img src="{{ asset('public/banners/' . $secondarybanner->image) }}" class="img-fluid">
                @else
                <img src="{{ $secondarybanner->image }}" class="img-fluid">
                @endif
                @else
                {{-- <img src="{{ URL::asset('frontend/images/add-image.png') }}" class="img-fluid"> --}}
            @endif


            <div class="overlay-content">
                <p class="text-uppercase add-sub-title"> Sparkle with Elegance</p>
                <h1 class="w-50 add-main-title">Bonica Jewels – Adorn Yourself in Luxury</h1>
                <p class="w-50 add-description">Discover timeless rings, earrings, pendants, necklaces, bracelets, and
                    findings—expertly crafted to add elegance, charm, and brilliance to your style.</p>
                <a href="#" class="btn add-btn">know more <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </div>
    <!-- ADD ENDS -->


    <!-- LATEST COLLECTION STARTS -->
    <div class="latest-collection-container container-fluid mt-5">
        <div class="container">
            <div class="latest-collection-titles  gap-2 position-relative">
                <p class="text-uppercase">Redefining Elegance Beautifully</p>
                <h1 class="text-uppercase"><span> Latest Collection </span>- Elegance Redefined</h1>
            </div>
        </div>

        {{-- <div class="container mt-5">
                <div id="latestCollection" class="latest-collection-slider">
                    <div class="latest-collection-product ">
                        <img src="{{url('frontend/images/latest-collection/latest-collection-1.png')}}" class="img-fluid" alt="Wrap Maxi Dress Blush">
                        <p class="text-uppercase latest-collection-title">Romantic Florals</p>
                        <h5 class="latest-collection-title">Wrap Maxi Dress Blush</h5>
                    </div>
                    <div class="latest-collection-product ">
                        <img src="{{url('frontend/images/latest-collection/latest-collection-2.png')}}" class="img-fluid" alt="Wrap Maxi Dress Blush">
                        <p class="text-uppercase latest-collection-title">Romantic Florals</p>
                        <h5 class="latest-collection-title">Wrap Maxi Dress Blush</h5>
                    </div>
                    <div class="latest-collection-product ">
                        <img src="{{url('frontend/images/latest-collection/latest-collection-3.png')}}" class="img-fluid" alt="Wrap Maxi Dress Blush">
                        <p class="text-uppercase latest-collection-title">Romantic Florals</p>
                        <h5 class="latest-collection-title">Wrap Maxi Dress Blush</h5>
                    </div>
                    <div class="latest-collection-product ">
                        <img src="{{url('frontend/images/latest-collection/latest-collection-4.png')}}" class="img-fluid" alt="Wrap Maxi Dress Blush">
                        <p class="text-uppercase latest-collection-title">Romantic Florals</p>
                        <h5 class="latest-collection-title">Wrap Maxi Dress Blush</h5>
                    </div>
                    <div class="latest-collection-product ">
                        <img src="{{url('frontend/images/latest-collection/latest-collection-1.png')}}" class="img-fluid" alt="Wrap Maxi Dress Blush">
                        <p class="text-uppercase latest-collection-title">Romantic Florals</p>
                        <h5 class="latest-collection-title">Wrap Maxi Dress Blush</h5>
                    </div>
                </div>
            </div> --}}


        <div class="container mt-5">
            <div id="latestCollection" class="latest-collection-slider">
                @foreach ($latestProducts as $product)
                @if ($product->thumbnail != '')
                <div class="latest-collection-product">
                    @if ($product->thumbnail)
                    {{-- <a href="{{ route('product.details', $product->slug) }}"> --}}
                    <a href="{{ route('product.details', ['category' => $product->category->slug, 'slug' => $product->slug]) }}">
                        <img src="{{ asset($product->thumbnail) }}" class="img-fluid" alt="{{ $product->name }}">
                    </a>
                    <p class="text-uppercase latest-collection-title">{{ $product->name ?? 'New Arrival' }}</p>
                    <h5 class="latest-collection-title">{{ ucfirst($product->categories->name ?? 'New Arrival') }}</h5>
                    @endif
                </div>
                @endif
                @endforeach
            </div>
        </div>
    </div>
    <!-- LATEST COLLECTION ENDS -->


    <!-- ADD SIDEBAR STARTS -->
    <div class="add-slider container-fluid my-5">
        <div class="d-flex align-items-center justify-content-center gap-5 add-animation-slider">
            <h2 class="add-slider-text">Lorem Ipsum is simply dummy text of the printing</h2>
            <img src="{{('frontend/images/add-slider-image.png')}}" alt="" width="60" height="60">
            <h2 class="add-slider-text">Lorem Ipsum is simply dummy text of the printing</h2>
            <img src="{{url('frontend/images/add-slider-image.png')}}" alt="" width="60" height="60">
            <h2 class="add-slider-text">Lorem Ipsum is simply dummy text of the printing</h2>
        </div>
    </div>
    <!-- ADD SIDEBAR ENDS -->


    <!-- TESTIMONIALS STARTS -->
    <div class="container-fluid d-flex align-items-start justify-content-center mb-5">
        <div class="container row d-flex align-items-center justify-content-between">
            <div class="col-md-6 testimonial-items-main-component">
                <p class="text-uppercase testimonial-text">testimonial</p>
                <h1 class="testimonial-text">What People says</h1>
                <div class="testimonial-items">
                    <div class="testimonials-container d-flex flex-column gap-3 mt-5">
                        <div class="">
                            <img src="{{url('frontend/images/testimonial-icon-1.png')}}" alt="">
                        </div>
                        <div class="testimonial-content">
                            <p>Bonica Jewels offers exquisite craftsmanship and stunning designs. Every piece is
                                elegant, timeless, and beautifully made. I highly recommend them for anyone who
                                loves
                                fine jewelry!</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-end">
                            <img src="{{url('frontend/images/testimonial-icon-2.png')}}" alt="">
                        </div>
                        <div class="testimonial-user-detail d-flex flex-column gap-3">
                            <img src="{{url('frontend/images/testimonials-user-img.png')}}" alt="">
                            <p>- Sophia Reynolds <span class="testimonial-user-text ">Fashion Consultant</span></p>
                        </div>
                    </div>
                    <div class="testimonials-container d-flex flex-column gap-3 mt-5">
                        <div class="">
                            <img src="{{url('frontend/images/testimonial-icon-1.png')}}" alt="">
                        </div>
                        <div class="testimonial-content">
                            <p>Bonica Jewels offers exquisite craftsmanship and stunning designs. Every piece is
                                elegant, timeless, and beautifully made. I highly recommend them for anyone who
                                loves
                                fine jewelry!</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-end">
                            <img src="{{url('frontend/images/testimonial-icon-2.png')}}" alt="">
                        </div>
                        <div class="testimonial-user-detail d-flex flex-column gap-3">
                            <img src="{{url('frontend/images/testimonials-user-img.png')}}" alt="">
                            <p>- Sophia Reynolds <span class="testimonial-user-text ">Fashion Consultant</span></p>
                        </div>
                    </div>
                    <div class="testimonials-container d-flex flex-column gap-3 mt-5">
                        <div class="">
                            <img src="{{url('frontend/images/testimonial-icon-1.png')}}" alt="">
                        </div>
                        <div class="testimonial-content">
                            <p>Bonica Jewels offers exquisite craftsmanship and stunning designs. Every piece is
                                elegant, timeless, and beautifully made. I highly recommend them for anyone who
                                loves
                                fine jewelry!</p>
                        </div>
                        <div class="d-flex align-items-center justify-content-end">
                            <img src="{{url('frontend/images/testimonial-icon-2.png')}}" alt="">
                        </div>
                        <div class="testimonial-user-detail d-flex flex-column gap-3">
                            <img src="{{url('frontend/images/testimonials-user-img.png')}}" alt="">
                            <p>- Sophia Reynolds <span class="testimonial-user-text ">Fashion Consultant</span></p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 d-flex align-items-center justify-content-end testimonial-right-img">
                <img src="{{url('frontend/images/testimonial-img.png')}}" alt="">
            </div>
        </div>
    </div>
    <!-- TESTIMONIALS ENDS -->

</main>
<!-- MAIN ENDS -->

@endsection

@section('script')
<script>
    // Check if the success message exists
    const successMessage = document.getElementById('success-message');
    if (successMessage) {
        // Set a timeout to hide the success message after 5 seconds (5000ms)
        setTimeout(() => {
            successMessage.style.display = 'none';
        }, 3000); // 5000ms = 5 seconds
    }
</script>
@endsection
