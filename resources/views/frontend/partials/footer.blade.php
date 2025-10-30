<!-- FOOTER STARTS -->
<footer>
    <div class="container-fluid footer-main-container d-flex align-items-center justify-content-center flex-column">
        <div class="container row  footer-container">
            <div class="col-md-4  gap-4 footer-container-wadges">
                <div class="footer-logo">
                    <img src="{{ url('frontend/images/biglogowhite.png') }}" alt="">
                </div>
                <div class="footer-content">
                    <!-- {{-- <p>Discover timeless elegance with Bonica Jewels. Explore our exquisite collection of rings,
                        earrings, pendants, necklaces, bracelets, and findings, crafted with passion and precision.
                    </p> --}} -->


                    <div class="footer-contact-detail">
                        <div class=""><i class="fa-solid fa-phone-volume"></i></div>
                        <a style='margin-left: 8px;' href="tel:+91-9726444567">(+91) 9726444567</a>
                    </div>

                    <div class="footer-contact-detail">
                       <div class=""> <i class="fa-solid fa-envelope"></i></div>
                        <a style='margin-left: 8px;' href="#">info@bonica.com</a>
                    </div>
                    <div class="footer-contact-detail">
                        <div class=""><i class="fa-solid fa-location-dot"></i></div>
                        <a style='margin-left: 8px;' href="https://maps.app.goo.gl/mpsNqLoXay2Atdux8" target="_blank">104, Abhishree Avenue, Nehrunagar, Ahmedabad, India 380015
                        </a>
                    </div>
                </div>
                {{-- <div class="footer-social-icons">
                    <a href="https://www.instagram.com/bonicajewels" target="_blank"><i
                            class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.facebook.com/p/Bonica-Jewels-100075925074867/" target="_blank"><i
                            class="fa-brands fa-facebook"></i></a>
                    <a href=""><i class="fa-brands fa-youtube"></i></a>
                    <a href=""><i class="fa-brands fa-x-twitter"></i></a>
                </div> --}}
            </div>
            <div class="col-md-2  gap-4 footer-container-wadges">
                <div class="footer-category-title">
                    <h2>Quick Links</h2>
                </div>
                <div class="footer-category-links d-flex align-items-start justify-content-center gap-3 flex-column">
                    <a href="{{ route('home') }}">Home</a>
                    <a href="{{ route('all_product.details') }}">Collection</a>
                    <a href="{{ route('about') }}">About Us</a>
                    <a href="{{ route('blog') }}">Blogs</a>
                    <a href="#">FAQ</a>
                    <a href="#">Manufacturing Process</a>
                </div>
            </div>
            {{-- <div class="col-md-2  gap-4 footer-container-wadges">
                <div class="footer-category-title">
                    <h2>Categories</h2>
                </div>
                <div class="footer-category-links d-flex align-items-start justify-content-center gap-3 flex-column">
                    <a href="{{ route('viewcategory', ['slug' => 'rings']) }}">Rings</a>
                    <a href="{{ route('viewcategory', ['slug' => 'earrings']) }}">Earrings</a>
                    <a href="{{ route('viewcategory', ['slug' => 'pendant-set']) }}">Pendants</a>
                    <a href="{{ route('viewcategory', ['slug' => 'bracelets']) }}">Bracelets</a>
                    <a href="{{ route('viewcategory', ['slug' => 'necklace-set']) }}">Necklace Set</a>
                    <a href="{{ route('viewcategory', ['slug' => 'bangles']) }}">Bangles</a>
                </div>
            </div> --}}
            <div class="col-md-2  gap-4 footer-container-wadges">
                <div class="footer-category-title">
                    <h2>Help</h2>
                </div>
                <div class="footer-category-links d-flex align-items-start justify-content-center gap-3 flex-column">
                    <a href="#">Size Guide</a>
                    <a href="#">Privacy Policy</a>
                    <a href="#">Delivery & Returns</a>
                    <a href="#">Terms & Conditions</a>
                    <a href="{{ route('contact') }}">Contact</a>
                </div>
            </div>

            <div class="col-md-4  gap-4 footer-container-wadges">
                <div class="footer-category-title">
                    <h2 class="text-uppercase">Newsletter Signup</h2>
                </div>

                <form id="newsletterForm" action="{{ route('newsletter') }}" method="POST"
                    class="footer-search-input d-flex align-items-center justify-content-between">
                    @csrf
                    <input type="email" name="email" placeholder="Enter your mail id here" required>
                    <button type="submit" style="border: none; background: none;">
                        <i class="fa-solid fa-paper-plane"></i>
                    </button>
                </form>

                {{-- newsletter --}}
                <div class="footer-checkbox-input d-flex align-items-center justify-content-center gap-2">
                    <input type="checkbox" class="checkbox" id="termsCheckbox">
                    <p class="m-0">I agree with the <a href="">terms & conditions</a></p>
                </div>
                @if (session('newsletter_success'))
                    <div id="thankYouModal" class="custom-modal" style="display: flex;">
                        <div class="custom-modal-content">
                            <span class="close-modal" onclick="closeThankYouModal()">&times;</span>
                            <p>{{ session('newsletter_success') }}</p>
                        </div>
                    </div>
                @endif

                {{-- popup modal --}}
                <!-- Custom Terms & Conditions Modal -->
                <div id="termsModal" class="custom-modal" style="display: none;">
                    <div class="custom-modal-content">
                        <span class="close-modal" onclick="closeModal()">&times;</span>
                        <p>Please agree to the <a href="#">terms & conditions</a> before subscribing.</p>
                    </div>
                </div>

                <input type="hidden" id="newsletterSuccess" value="{{ session('newsletter_success') }}">
                <input type="hidden" id="newsletterError" value="{{ session('newsletter_error') }}">



                <div class="footer-social-icons">
                    <a href="https://www.instagram.com/bonicajewels" target="_blank"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://www.facebook.com/p/Bonica-Jewels-100075925074867/" target="_blank"><i class="fa-brands fa-facebook"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                    <a href="#"><i class="fa-brands fa-pinterest"></i></a>
                </div>
            </div>
        </div>
        <!-- COPY RIGHT STARTS -->
        <div class="footer-copy-right-container container d-flex align-items-center justify-content-between pt-3 mt-4">
            <p>© Copyright 2025. All Rights Reserved - Bonica.</p>
            <p>Designed & Developed by <a href="https://www.repletesoftware.com/"> Replete Software Pvt. Ltd. </a>
            </p>
        </div>
        <!-- COPY RIGHT ENDS -->
    </div>
</footer>
<!-- FOOTER ENDS -->

</body>

<script src="{{ url('frontend/js/script.js') }}"></script>
<script src="{{ url('frontend/bootstrap-5.3.8-dist/js/bootstrap.bundle.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

<!-- FONTAWESOME ICONS -->
<script src="https://kit.fontawesome.com/3f158b2d89.js" crossorigin="anonymous"></script>

<!-- BOOTSTRAP  -->
<script src="{{ asset('assets/bootstrap/bootstrap.bundle.min.js') }}"></script>

<!-- AOS FOR ANIMATIONS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();
</script>


<!-- JQUERY CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- SLICK SLIDER CDN -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.js"
    integrity="sha512-HGOnQO9+SP1V92SrtZfjqxxtLmVzqZpjFFekvzZVWoiASSQgSr4cw9Kqd2+l8Llp4Gm0G8GIFJ4ddwZilcdb8A=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>


    <!-- NAVIGATION BAR -->
     <!-- JS -->
<script>
const menuToggle = document.getElementById('menuToggle');
const mobileSidebar = document.getElementById('mobileSidebar');
const closeSidebar = document.getElementById('closeSidebar');
const overlay = document.getElementById('overlay');

menuToggle.addEventListener('click', () => {
  mobileSidebar.classList.add('active');
  overlay.classList.add('active');
});
closeSidebar.addEventListener('click', () => {
  mobileSidebar.classList.remove('active');
  overlay.classList.remove('active');
});
overlay.addEventListener('click', () => {
  mobileSidebar.classList.remove('active');
  overlay.classList.remove('active');
});
</script>

<script src="script.js"></script>
<!-- FONTAWESOME ICONS -->
<!-- <script src="https://kit.fontawesome.com/3f158b2d89.js" crossorigin="anonymous"></script> -->
 <script src="https://kit.fontawesome.com/d9e1dfcc89.js" crossorigin="anonymous"></script>
<!-- AOS FOR ANIMATIONS -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
    AOS.init();
</script>

<script type="text/javascript">
    // BANNER SLIDER
    $('.banner-main-section').slick({
        dots: true,
        arrows: true,
        infinity: true,
        speed: 2000,
        autoplay: true,
        autoplaySpeed: 2000,
        slidesToShow: 1,
        adaptiveHeight: true,
        drag: true,
        prevArrow: '<div class="slick-arrow prev"><span class="fa fa-angle-left"></span></div>',
        nextArrow: '<div class="slick-arrow next"><span class="fa fa-angle-right"></span></div>',
        responsive: [{
                breakpoint: 768,
                settings: {
                    arrows: false,
                    centerMode: true,
                    // centerPadding: '40px',
                    slidesToShow: 1,
                }
            },
            {
                breakpoint: 480,
                settings: {
                    arrows: false,
                    centerMode: true,
                    // centerPadding: '40px',
                    slidesToShow: 1,
                }
            }
        ]
    })


    // LATEST COLLECTION SLIDER
    $('.bonica-products-list').slick({
        slidesToShow: 4,
        slidesToScroll: 1, // Ensures sliding one by one
        autoplay: true,
        autoplaySpeed: 2000,
        responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1 // Move one item at a time
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1 // Move one item at a time
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1 // Move one item at a time
                }
            }
        ]
    });


    // TESTIMONIALS SLIDER
    $('.testimonial-items').slick({
        dots: true,
        arrows: true,
        infinity: true,
        speed: 1000,
        autoplay: true,
        slidesToShow: 1,
        adaptiveHeight: true,
        drag: true,
        autoplaySpeed: 2000,
    })



    // LATEST COLLECTION SLIDER
    $('.latest-collection-slider').slick({
        slidesToShow: 4,
        slidesToScroll: 1, // Ensures sliding one by one
        autoplay: true,
        autoplaySpeed: 2000,
        // prevArrow: '<div class="slick-arrow prev"><span class="fa fa-angle-left"></span></div>',
        // nextArrow: '<div class="slick-arrow next"><span class="fa fa-angle-right"></span></div>',
        responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1 // Move one item at a time
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1 // Move one item at a time
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1 // Move one item at a time
                }
            }
        ]
    });



    // ...............PRODUCT DETAILING PAGE ...................
    $('.product-main-img').slick({
        slidesToShow: 1,
        slidesToScroll: 1,
        arrows: false,
        fade: true,
        asNavFor: 'product-sub-imgs'
    });

    $('product-sub-imgs').slick({
        slidesToShow: 4,
        slidesToScroll: 1,
        asNavFor: '.product-main-img',
        dots: true,
        centerMode: true,
        focusOnSelect: true,
        vertical: true, // Enables vertical scrolling
        verticalSwiping: true // Enables vertical swiping
    });



    // ......REALATED PRODUCT
    $('.related-product-list').slick({
        slidesToShow: 4,
        slidesToScroll: 1, // Ensures sliding one by one
        autoplay: true,
        autoplaySpeed: 2000,
        responsive: [{
                breakpoint: 1024,
                settings: {
                    slidesToShow: 3,
                    slidesToScroll: 1 // Move one item at a time
                }
            },
            {
                breakpoint: 768,
                settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1 // Move one item at a time
                }
            },
            {
                breakpoint: 480,
                settings: {
                    slidesToShow: 1,
                    slidesToScroll: 1 // Move one item at a time
                }
            }
        ]
    });
</script>

<script>
    function selectItem(element) {
        document.getElementById("showing-products-dropdown1").textContent = element.textContent;
    }

    function selectItem(element) {
        document.getElementById("short-by-products-dropdown1").textContent = element.textContent;
    }
</script>

{{-- custom popup model to agree terms and condition --}}
<script>
    function closeModal() {
        document.getElementById('termsModal').style.display = 'none';
    }

    document.getElementById('newsletterForm').addEventListener('submit', function(e) {
        const checkbox = document.getElementById('termsCheckbox');
        if (!checkbox.checked) {
            e.preventDefault();
            document.getElementById('termsModal').style.display = 'flex';
        }
    });

    // Optional: close on outside click
    window.onclick = function(event) {
        const modal = document.getElementById('termsModal');
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>

<script>
    function closeThankYouModal() {
        const modal = document.getElementById(' ');
        if (modal) modal.style.display = 'none';
    }

    // Optional auto-close after 5 seconds
    window.addEventListener('load', function() {
        const modal = document.getElementById('thankYouModal');
        if (modal) {
            setTimeout(() => {
                modal.style.display = 'none';
            }, 5000);
        }
    });
</script>

{{-- newsletter modal --}}
<script>
    function closeModal(id) {
        const modal = document.getElementById(id);
        if (modal) modal.remove();
    }

    window.addEventListener('DOMContentLoaded', function () {
        const successMsg = document.getElementById('newsletterSuccess')?.value;
        const errorMsg = document.getElementById('newsletterError')?.value;

        if (successMsg || errorMsg) {
            const modalHTML = `
                <div id="newsletterModal" class="custom-modal" style="display: flex;">
                    <div class="custom-modal-content">
                        <span class="close-modal" onclick="closeModal('newsletterModal')">&times;</span>
                        <p>${successMsg || errorMsg}</p>
                    </div>
                </div>
            `;
            document.body.insertAdjacentHTML('beforeend', modalHTML);

            setTimeout(() => {
                const modal = document.getElementById('newsletterModal');
                if (modal) modal.remove();
            }, 5000);
        }
    });
</script>


@if (Session::has('subscribe'))
    <script>
        Swal.fire('success', "{{ Session::get('subscribe') }}", 'success');
    </script>
@endif
@if (Session::has('submitted'))
    <script>
        Swal.fire('success', "{{ Session::get('submitted') }}", 'success');
    </script>
@endif
{{-- JQUERY --}}
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<!-- category dropdown -->
<script>
  function showDropdown(element) {
    const dropdown = element.querySelector('.dropdown-menu');
    if (dropdown) dropdown.style.display = 'block';
  }

  function hideDropdown(element) {
    const dropdown = element.querySelector('.dropdown-menu');
    if (dropdown) dropdown.style.display = 'none';
  }
</script>



<!-- SEARCH MODAL -->
 <script>
document.addEventListener("DOMContentLoaded", function() {
  const searchBtn = document.querySelector(".unique-search-btn");
  const searchOverlay = document.getElementById("uniqueSearchOverlay");
  const searchClose = document.getElementById("uniqueSearchClose");
  const searchInput = document.querySelector(".unique-search-input");

  // Open
  searchBtn.addEventListener("click", () => {
    searchOverlay.style.display = "flex";
    setTimeout(() => searchInput.focus(), 100); // focus input
  });

  // Close with X
  searchClose.addEventListener("click", () => {
    searchOverlay.style.display = "none";
  });

  // Close when clicking outside box
  searchOverlay.addEventListener("click", (e) => {
    if (e.target === searchOverlay) {
      searchOverlay.style.display = "none";
    }
  });

  // Close with Escape
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape") {
      searchOverlay.style.display = "none";
    }
  });
});
</script>

@yield('script')
</html>
