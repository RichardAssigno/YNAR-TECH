<!--<< Mouse Cursor Start >>-->
<div class="mouse-cursor cursor-outer"></div>
<div class="mouse-cursor cursor-inner"></div>

<!-- Back To Top Start -->
<div class="scroll-up">
    <svg class="scroll-circle svg-content" width="100%" height="100%" viewBox="-1 -1 102 102">
        <path d="M50,1 a49,49 0 0,1 0,98 a49,49 0 0,1 0,-98" />
    </svg>
</div>

<!-- Offcanvas Area Start -->
<div class="fix-area">
    <div class="offcanvas__info">
        <div class="offcanvas__wrapper">
            <div class="offcanvas__content">
                <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                    <div class="offcanvas__logo">
                        <a href="index.html">
                            <img src="{{asset("assets/img/logo/Logo-YNAR.png")}}" width="100px" height="100px" alt="logo-img">
                        </a>
                    </div>
                    <div class="offcanvas__close">
                        <button>
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                </div>
                <p class="text d-none d-xl-block">
                    This involves interactions between a business and its customers. It's about meeting customers' needs and resolving their problems. Effective customer service is crucial.
                </p>
                <div class="mobile-menu fix mb-3"></div>
                <div class="offcanvas__contact">
                    <h4>Contact Info</h4>
                    <ul>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon">
                                <i class="fal fa-map-marker-alt"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="#">Yamoussoukro, Makora Terminus</a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-envelope"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="https://modinatheme.com/cdn-cgi/l/email-protection#95fcfbf3fad5f0edf4f8e5f9f0bbf6faf8"><span class="mailto:info@azent.com"><span class="__cf_email__" data-cfemail="5c35323a331c39243d312c3039723f3331">assigno.yao@ynartech.com</span></span></a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-clock"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="#">Lun-Diman, 24H / 24 </a>
                            </div>
                        </li>
                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="far fa-phone"></i>
                            </div>
                            <div class="offcanvas__contact-text">
                                <a href="tel:+11002345909">+225 07-88-63-20-55</a>
                            </div>
                        </li>
                    </ul>
                    <div class="header-button mt-4">
                        <a href="{{route("boutique.index")}}" class="theme-btn">Commandez Maintenant <i class="far fa-arrow-right"></i></a>
                    </div>
                    <div class="social-icon d-flex align-items-center">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="offcanvas__overlay"></div>
<!-- Header Area Start -->
<header class="header-section-3">
    <div class="header-top-section">
        <div class="container-fluid">
            <div class="header-top-wrapper">
                <ul class="contact-list">
                    <li>
                        <i class="far fa-envelope"></i>
                        <a href="" class="link"><span class="__cf_email__" data-cfemail="7e171018113e1b061f130e121b501d1113">assigno.yao@ynartech.com</span></a>
                    </li>
                    <li>
                        <i class="fas fa-map-marker-alt"></i>
                        Yamoussoukro, Makora Terminus
                    </li>
                    <li>
                        <i class="fas fa-phone-alt"></i>
                        07-88-63-20-55 / 01-73-49-40-01
                    </li>
                </ul>
                <div class="header-top-right">
                    <div class="social-icon d-flex align-items-center">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-pinterest-p"></i></a>
                    </div>
                    <div class="nice-items">
                        <div class="nice-select" tabindex="0">
                                <span class="current">
                                    USD
                                </span>
                            <ul class="list">
                                <li data-value="1" class="option selected focus">
                                    EURO
                                </li>
                                <li data-value="1" class="option">
                                    CNY
                                </li>
                                <li data-value="1" class="option">
                                    BSD
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div id="header-sticky" class="header-1 style-3">
        <div class="container-fluid">
            <div class="mega-menu-wrapper">
                <div class="header-main">
                    <div class="header-left">
                        <div class="logo">
                            <a href="{{route("accueil.index")}}" class="header-logo">
                                <img src="{{asset("assets/img/logo/Logo-YNAR.png")}}" width="80px" height="80px" alt="logo-img">
                            </a>
                            <a href="{{route("accueil.index")}}" class="header-logo-2">
                                <img src="{{asset("assets/img/logo/Logo-YNAR.png")}}" width="80px" height="80px" alt="logo-img">
                            </a>
                        </div>
                    </div>
                    <div class="mean__menu-wrapper">
                        <div class="main-menu">
                            <nav id="mobile-menu">
                                @include("layouts.nav")
                            </nav>
                        </div>
                    </div>
                    <div class="header-right d-flex justify-content-end align-items-center">
                        <a href="#0" class="search-trigger search-icon"><i class="fal fa-search"></i></a>
                        <a href="sign-in.html" class="user-icon"><i class="far fa-user"></i></a>
                        <div class="menu-cart">
                            <button id="openButton" class="cart-icon">
                                <i class="far fa-shopping-cart"></i>
                            </button>
                        </div>
                        <div class="header__hamburger d-xl-none my-auto">
                            <div class="sidebar__toggle">
                                <i class="far fa-bars"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Sidebar Area Here -->
<div id="targetElement" class="side_bar slideInRight side_bar_hidden">
    <div class="side_bar_overlay"></div>
    <div class="cart-title mb-50">
        <h4>Shopping cart</h4>
    </div>
    <div class="cartmini__widget">
        <div class="cartmini__widget-item">
            <div class="cartmini__thumb">
                <a href="product-details.html">
                    <img src="assets/img/header/product-1.jpg" alt="img">
                </a>
            </div>
            <div class="cartmini__content">
                <h5><a href="product-details.html">Level Bolt Smart Lock</a></h5>
                <div class="cartmini__price-wrapper">
                    <span class="cartmini__price">$46.00</span>
                    <span class="cartmini__quantity">x2</span>
                </div>
            </div>
            <button class="cartmini__del"><i class="fal fa-times"></i></button>
        </div>
        <div class="cartmini__widget-item">
            <div class="cartmini__thumb">
                <a href="product-details.html">
                    <img src="assets/img/header/product-2.jpg" alt="img">
                </a>
            </div>
            <div class="cartmini__content">
                <h5><a href="product-details.html">Trademil for younger</a></h5>
                <div class="cartmini__price-wrapper">
                    <span class="cartmini__price">$78.00</span>
                    <span class="cartmini__quantity">x1</span>
                </div>
            </div>
            <button class="cartmini__del"><i class="fal fa-times"></i></button>
        </div>
        <div class="cartmini__widget-item">
            <div class="cartmini__thumb">
                <a href="product-details.html">
                    <img src="assets/img/header/product-3.jpg" alt="img">
                </a>
            </div>
            <div class="cartmini__content">
                <h5><a href="product-details.html">ViewSonic VP2756-2K</a></h5>
                <div class="cartmini__price-wrapper">
                    <span class="cartmini__price">$98.00</span>
                    <span class="cartmini__quantity">x3</span>
                </div>
            </div>
            <button class="cartmini__del"><i class="fal fa-times"></i></button>
        </div>
        <div class="cartmini__checkout">
            <div class="cartmini__checkout-title mb-4">
                <h4>Subtotal:</h4>
                <span>$113.00</span>
            </div>
            <div class="cartmini__checkout-btn">
                <a href="shop-cart.html" class="theme-btn mb-2 w-100"> view cart</a>
                <a href="checkout.html" class="theme-btn w-100 style-2"> checkout</a>
            </div>
        </div>
    </div>
    <button id="closeButton" class="x-mark-icon"><i class="fas fa-times"></i></button>
</div>

<!-- Search Area Start -->
<div class="search-wrap">
    <div class="search-inner">
        <i class="fas fa-times search-close" id="search-close"></i>
        <div class="search-cell">
            <form method="get">
                <div class="search-field-holder">
                    <input type="search" class="main-search-input" placeholder="Search...">
                </div>
            </form>
        </div>
    </div>
</div>
