<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ url('frontend/images/smalllogowhite.png') }}" type="image/x-icon">
    <title>Bonica Jewels</title>
    <link rel="stylesheet" href="{{ url('frontend/css/style.css') }}">
    <link rel="stylesheet" href="{{ url('frontend/css/responsive.css') }}">
    <link href="{{ asset('assets/bootstrap/bootstrap.min.css') }}" rel="stylesheet">
    <!-- GOOGLE FONTS -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Marcellus&family=Outfit:wght@100..900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


    <!-- Slick Slider CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css"
        href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />


    <!-- Slick Slider CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css">

    <!-- Lightbox CSS (optional for zoom) -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet" />



    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- <link rel="stylesheet" href="css/bootstrap.min.css"> -->
    <link rel="stylesheet" href="{{ url('frontend/bootstrap-5.3.8-dist/css/bootstrap.min.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

    <!-- AOS FOR ANIMATIONS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    <!-- SLICK SLIDER CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick-theme.min.css"
        integrity="sha512-17EgCFERpgZKcm0j0fEq1YCJuyAWdz9KUtv1EjVuaOz8pDnh/0nZxmU6BBXwaaxqoi9PQXnRWqlcDB027hgv9A=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/slick-carousel/1.9.0/slick.min.css"
        integrity="sha512-yHknP1/AwR+yx26cB1y0cjvQUMvEa2PFzt1c9LlS4pRQ5NOTZFWbhBig+X9G9eYW/8m0/4OXNx8pxJ6z57x0dw=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>

    <!-- HEADER STARTS -->

<header>
  <!-- Navbar Top Row -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white py-2">
    <div class="container d-flex justify-content-between align-items-center">

      <!-- Left: Contact + Search -->
      <div class="mobile-search gap-3 ">
        <a href="{{ route('contact') }}" class="nav-link d-flex align-items-center gap-1">
          <i class="fa-regular fa-comment-dots"></i> Contact
        </a>
        <!-- <a href="#" class="nav-link"><i class="fa-solid fa-magnifying-glass"></i></a> -->
       <a href="javascript:void(0)" class="unique-search-btn">
        <i class="fa-solid fa-magnifying-glass"></i>
      </a>
      </div>

      <!-- Center: Logo/Brand -->
      <a class="navbar-brand fw-bold fs-3 text-uppercase letter-spacing-2" href="{{ route('home') }}">
        <img src="{{ url('frontend/images/logo.png') }}" class="navbar-logo" alt="" />
      </a>

      <!-- Right: Icons + Mobile Toggle -->
      <div class="d-flex align-items-center gap-3">
        <!-- Wishlist -->
        <a href="#" class="position-relative topbar-icons d-none d-lg-block">
          <i class="fa-regular fa-heart fs-5"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-dark text-white">0</span>
        </a>
        <!-- Account -->
        <a href="@if(auth()->user()) {{ route('logout') }} @else {{ route('user.login') }} @endif"
           class="position-relative topbar-icons d-none d-lg-block">
          @if(auth()->user())
            <i class="fa-solid fa-right-from-bracket fs-5"></i>
          @else
            <i class="fa-regular fa-user fs-5"></i>
          @endif
        </a>
        <!-- Cart -->
        <!-- <a href="#" class="position-relative topbar-icons d-none d-lg-block">
          <i class="fa-solid fa-cart-flatbed"></i>
          <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle bg-dark text-white">0</span>
        </a> -->

        <!-- Hamburger (mobile only) -->
        <button class="btn d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
          <i class="fa-solid fa-bars fs-4"></i>
        </button>
      </div>
    </div>
  </nav>
  <!-- Search Modal -->
  <div class="unique-search-overlay" id="uniqueSearchOverlay">
  <div class="unique-search-box">
    <span class="unique-search-close" id="uniqueSearchClose">&times;</span>
    <input type="text" class="unique-search-input" placeholder="Search...">
    <button class="unique-search-submit">Search</button>
  </div>
</div>

  <!-- Desktop Menu (visible on lg+) -->
  <div class="bg-white shadow-sm d-none d-lg-block">
    <div class="container-fluid d-flex justify-content-center">
      <ul class="navbar-nav gap-4 py-2 main-navigation-menu">
        <!-- Example: Rings -->
         <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-uppercase" href="{{ url('rings') }}">
                <img src="{{ url('frontend/Assets/Menu-images/ring.png') }}" class="nav-menu-image" alt="">
                 Rings
            </a>

            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="{{ url('rings') }}">
                        All Rings
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        Bands
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        Solitaire
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        Cocktail
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        Stones
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        Men’s Ring
                    </a>
                </li>
            </ul>





            {{-- <ul class="dropdown-menu">
                @foreach ($ringsubcategories as $subcategory)
                    <li>
                        <a class="dropdown-item"
                            href="{{ url('category/' . $subcategory->slug) }}">
                            {{ ucfirst($subcategory->name) }}
                        </a>
                    </li>
                @endforeach
            </ul> --}}
         </li>
         <!-- Earrings -->
         <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-uppercase" href="{{ url('earrings') }}">
                <img src="{{ url('frontend/Assets/Menu-images/earrings.png') }}" class="nav-menu-image" alt="">
                Earrings
            </a>

            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="{{ url('earrings') }}">
                        All Earrings
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        Studs
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Ropes
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Bali
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Hoops
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Stones
                    </a>
                </li>

            </ul>
            {{-- <ul class="dropdown-menu">
                @foreach ($earringsubcategories as $subcategory)
                    <li>
                        <a class="dropdown-item"
                            href="{{ url('category/' . $subcategory->slug) }}">
                            {{ ucfirst($subcategory->name) }}
                        </a>
                    </li>
                @endforeach
            </ul> --}}
         </li>

         <!-- Pendants -->
         <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-uppercase" href="{{ url('pendant-set') }}">
                   <img src="{{ url('frontend/Assets/Menu-images/pendant.png') }}" class="nav-menu-image" alt="">
                 Pendants </a>

            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="{{ url('pendant-set') }}">
                        All Pendants
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        Everyday Wear
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Solitaire
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Stones
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Exclusive Pendants
                    </a>
                </li>
            </ul>
            {{-- <ul class="dropdown-menu">
               @foreach ($bracletsubcategories as $subcategory)
                    <li>
                        <a class="dropdown-item"
                            href="{{ url('category/' . $subcategory->slug) }}">
                            {{ ucfirst($subcategory->name) }}
                        </a>
                    </li>
                @endforeach
            </ul> --}}
         </li>

         <!-- Bracelets -->
         <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-uppercase" href="{{ url('bracelets') }}">
                  <img src="{{ url('frontend/Assets/Menu-images/bracelet.png') }}" class="nav-menu-image" alt="">
                Bracelets </a>

            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="{{ url('bracelets') }}">
                        All Bracelets
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        Tennis
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Stiff
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Exclusive Bracelets
                    </a>
                </li>
            </ul>

            {{-- <ul class="dropdown-menu">
               @foreach ($pendantsubcategories as $subcategory)
                    <li>
                        <a class="dropdown-item"
                            href="{{ url('category/' . $subcategory->slug) }}">
                            {{ ucfirst($subcategory->name) }}
                        </a>
                    </li>
                @endforeach
            </ul> --}}
         </li>


         <!-- Necklaces -->
         <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-uppercase" href="{{ url('necklace-set') }}">
                <img src="{{ url('frontend/Assets/Menu-images/necklace.png') }}" class="nav-menu-image" alt="">
                 Necklaces
            </a>

            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="{{ url('necklace-set') }}">
                        All Necklaces
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        Light Necklace
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Heavy Necklace
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Designer Necklace
                    </a>
                </li>
            </ul>
            {{-- <ul class="dropdown-menu">
                @foreach ($necklacesubcategories as $subcategory)
                    <li>
                        <a class="dropdown-item"
                            href="{{ url('subcategory/' . $subcategory->slug) }}">
                            {{ ucfirst($subcategory->name) }}
                        </a>
                    </li>
                @endforeach
            </ul> --}}
         </li>


         <!-- Bangles -->
         <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-uppercase" href="{{ url('bangles') }}">
                  <img src="{{ url('frontend/Assets/Menu-images/bangle.png') }}" class="nav-menu-image" alt="">
                  Bangles
            </a>
            <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="{{ url('bangles') }}">
                        All Bangles
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        Solitaire
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Light Weight
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Heavy Weight
                    </a>
                </li>
            </ul>
            {{-- <ul class="dropdown-menu">
               @foreach ($banglesubcategories as $subcategory)
                    <li>
                        <a class="dropdown-item"
                            href="{{ url('subcategory/' . $subcategory->slug) }}">
                            {{ ucfirst($subcategory->name) }}
                        </a>
                    </li>
               @endforeach
            </ul> --}}
         </li>

         <!-- About -->
         <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle text-uppercase" href="{{ route('about') }}">
                  <img src="{{ url('frontend/Assets/Menu-images/about.png') }}" class="nav-menu-image" alt="">
                  About
             </a>
             <ul class="dropdown-menu">
                <li>
                    <a class="dropdown-item" href="#">
                        Our Stories
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Manufacturing Process
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        FAQ
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Size Guide
                    </a>
                </li>
                <li>
                    <a class="dropdown-item" href="#">
                        Blogs
                    </a>
                </li>
             </ul>
            {{-- <ul class="dropdown-menu">
               @foreach ($banglesubcategories as $subcategory)
                    <li>
                        <a class="dropdown-item"
                            href="{{ url('subcategory/' . $subcategory->slug) }}">
                            {{ ucfirst($subcategory->name) }}
                        </a>
                    </li>
               @endforeach
            </ul> --}}
         </li>
      </ul>
    </div>
  </div>

  <!-- Mobile Offcanvas Sidebar -->
  <div class="offcanvas offcanvas-start" tabindex="-1" id="mobileMenu">
    <div class="offcanvas-header">
      <h5 class="offcanvas-title">Menu</h5>
      <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
  <div class="offcanvas-body">
  <div class="accordion" id="menuAccordion">

    <!-- Rings -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingRings">
        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRings" aria-expanded="false" aria-controls="collapseRings">
          <img src="{{ url('frontend/Assets/Menu-images/ring.png') }}" class="nav-menu-image me-2" alt="">
          Rings
        </button>
      </h2>
      <div id="collapseRings" class="accordion-collapse collapse" aria-labelledby="headingRings" data-bs-parent="#menuAccordion">
        <div class="accordion-body p-0">
          <ul class="list-unstyled mb-0">
            @foreach ($ringsubcategories as $subcategory)
              <li>
                <a class="dropdown-item" href="{{ url('category/' . $subcategory->slug) }}">
                  {{ ucfirst($subcategory->name) }}
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>

    <!-- Earrings -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingEarrings">
        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseEarrings" aria-expanded="false" aria-controls="collapseEarrings">
          <img src="{{ url('frontend/Assets/Menu-images/earrings.png') }}" class="nav-menu-image me-2" alt="">
          Earrings
        </button>
      </h2>
      <div id="collapseEarrings" class="accordion-collapse collapse" aria-labelledby="headingEarrings" data-bs-parent="#menuAccordion">
        <div class="accordion-body p-0">
          <ul class="list-unstyled mb-0">
            @foreach ($earringsubcategories as $subcategory)
              <li>
                <a class="dropdown-item" href="{{ url('category/' . $subcategory->slug) }}">
                  {{ ucfirst($subcategory->name) }}
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>

    <!-- Bracelets -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingBracelets">
        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBracelets" aria-expanded="false" aria-controls="collapseBracelets">
          <img src="{{ url('frontend/Assets/Menu-images/bracelet.png') }}" class="nav-menu-image me-2" alt="">
          Bracelets
        </button>
      </h2>
      <div id="collapseBracelets" class="accordion-collapse collapse" aria-labelledby="headingBracelets" data-bs-parent="#menuAccordion">
        <div class="accordion-body p-0">
          <ul class="list-unstyled mb-0">
            @foreach ($bracletsubcategories as $subcategory)
              <li>
                <a class="dropdown-item" href="{{ url('category/' . $subcategory->slug) }}">
                  {{ ucfirst($subcategory->name) }}
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>

    <!-- Pendants -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingPendants">
        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePendants" aria-expanded="false" aria-controls="collapsePendants">
          <img src="{{ url('frontend/Assets/Menu-images/pendant.png') }}" class="nav-menu-image me-2" alt="">
          Pendants
        </button>
      </h2>
      <div id="collapsePendants" class="accordion-collapse collapse" aria-labelledby="headingPendants" data-bs-parent="#menuAccordion">
        <div class="accordion-body p-0">
          <ul class="list-unstyled mb-0">
            @foreach ($pendantsubcategories as $subcategory)
              <li>
                <a class="dropdown-item" href="{{ url('category/' . $subcategory->slug) }}">
                  {{ ucfirst($subcategory->name) }}
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>

    <!-- Necklaces -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingNecklaces">
        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNecklaces" aria-expanded="false" aria-controls="collapseNecklaces">
          <img src="{{ url('frontend/Assets/Menu-images/necklace.png') }}" class="nav-menu-image me-2" alt="">
          Necklaces
        </button>
      </h2>
      <div id="collapseNecklaces" class="accordion-collapse collapse" aria-labelledby="headingNecklaces" data-bs-parent="#menuAccordion">
        <div class="accordion-body p-0">
          <ul class="list-unstyled mb-0">
            @foreach ($necklacesubcategories as $subcategory)
              <li>
                <a class="dropdown-item" href="{{ url('subcategory/' . $subcategory->slug) }}">
                  {{ ucfirst($subcategory->name) }}
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>

    <!-- Bangles -->
    <div class="accordion-item">
      <h2 class="accordion-header" id="headingBangles">
        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapseBangles" aria-expanded="false" aria-controls="collapseBangles">
          <img src="{{ url('frontend/Assets/Menu-images/bangle.png') }}" class="nav-menu-image me-2" alt="">
          Bangles
        </button>
      </h2>
      <div id="collapseBangles" class="accordion-collapse collapse" aria-labelledby="headingBangles" data-bs-parent="#menuAccordion">
        <div class="accordion-body p-0">
          <ul class="list-unstyled mb-0">
            @foreach ($banglesubcategories as $subcategory)
              <li>
                <a class="dropdown-item" href="{{ url('subcategory/' . $subcategory->slug) }}">
                  {{ ucfirst($subcategory->name) }}
                </a>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>

  </div>
</div>

  </div>
</header>

    <!-- HEADER ENDS -->
