<!DOCTYPE html>
<html lang="en">
<!--<< Header Area >>-->
<head>
    @include("layouts.header")

    @include("layouts.css")
</head>

<body>

@include("layouts.loader")

@include("layouts.enteteaccueil")



<!-- Hero Section Start -->
<section class="hero-section-3">
    <div class="swiper-dot-2">
        <div class="dots"></div>
    </div>
    <div class="swiper hero-slider">
        <div class="swiper-wrapper">
            <div class="swiper-slide">
                <div class="hero-3">
                    <div class="hero-bg bg-cover" style="background-image: url('assets/img/hero/hero-bg-1.jpg');"></div>
                    <div class="container">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content">
                                    <h1>
                                        Imprimerie
                                    </h1>
                                    <p>
                                        Transformez vos idées en supports imprimés haut de gamme qui valorisent votre
                                        image et laissent une empreinte durable.
                                    </p>
                                </div>
                                <div class="hero-button">
                                    <a href="shop-details.html" class="theme-btn">Cliquez pour créer votre produit sur
                                        mésure</a>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="hero-image">
                                    <img src="assets/img/hero/hero-1.png" alt="img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="hero-3">
                    <div class="hero-bg bg-cover" style="background-image: url('assets/img/hero/hero-bg-2.jpg');"></div>
                    <div class="container">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content">
                                    <h1>
                                        Informatique
                                    </h1>
                                    <p>
                                        Transformez vos idées en solutions logicielles haut de gamme qui marquent et
                                        durent.
                                    </p>
                                </div>
                                <div class="hero-button">
                                    <a href="shop-details.html" class="theme-btn">Savoir plus</a>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="hero-image">
                                    <img src="assets/img/hero/hero-2.png" alt="img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="hero-3">
                    <div class="hero-bg bg-cover" style="background-image: url('assets/img/hero/hero-bg-1.jpg');"></div>
                    <div class="container">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content">
                                    {{--<h6>custom boxes</h6>--}}
                                    <h1>
                                        Photographie et Vidéo
                                    </h1>
                                    <p>
                                        Donnez vie à vos idées avec des photos et vidéos uniques qui séduisent et
                                        marquent les esprits
                                    </p>
                                </div>
                                <div class="hero-button">
                                    <a href="shop-details.html" class="theme-btn">Savoir plus</a>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="hero-image">
                                    <img src="assets/img/hero/hero-1.png" alt="img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="swiper-slide">
                <div class="hero-3">
                    <div class="hero-bg bg-cover" style="background-image: url('assets/img/hero/hero-bg-1.jpg');"></div>
                    <div class="container">
                        <div class="row g-4 align-items-center">
                            <div class="col-lg-6">
                                <div class="hero-content">
                                    {{--<h6>custom boxes</h6>--}}
                                    <h1>
                                        Infographie
                                    </h1>
                                    <p>
                                        De l’idée au design, nous donnons forme à vos visions avec des créations uniques
                                        et mémorables.
                                    </p>
                                </div>
                                <div class="hero-button">
                                    <a href="shop-details.html" class="theme-btn">Savoir plus</a>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="hero-image">
                                    <img src="assets/img/hero/hero-1.png" alt="img">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Shop Catagory Section Start -->
<section class="shop-catagories-section-3 fix section-padding">
    <div class="container">
        <div class="swiper catagory-product-slider">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="shop-catagories-item">
                        <div class="thumb">
                            <img src="assets/img/catagories/10.png" alt="img">
                        </div>
                        <div class="content">
                            <h3><a href="shop-details.html">Letterhead & Stamps</a></h3>
                            <p>312 Product</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="shop-catagories-item">
                        <div class="thumb">
                            <img src="assets/img/catagories/11.png" alt="img">
                        </div>
                        <div class="content">
                            <h3><a href="shop-details.html">Clothing t- Shirt</a></h3>
                            <p>312 Product</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="shop-catagories-item">
                        <div class="thumb">
                            <img src="assets/img/catagories/12.png" alt="img">
                        </div>
                        <div class="content">
                            <h3><a href="shop-details.html">Package Craft</a></h3>
                            <p>312 Product</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="shop-catagories-item">
                        <div class="thumb">
                            <img src="assets/img/catagories/13.png" alt="img">
                        </div>
                        <div class="content">
                            <h3><a href="shop-details.html">Cover Printing</a></h3>
                            <p>312 Product</p>
                        </div>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="shop-catagories-item">
                        <div class="thumb">
                            <img src="assets/img/catagories/14.png" alt="img">
                        </div>
                        <div class="content">
                            <h3><a href="shop-details.html">Sticker Printing</a></h3>
                            <p>312 Product</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Shop Banner Section Start -->
<section class="shop-banner-section-2 fix section-padding pt-0">
    <div class="container">
        <div class="row g-4">
            <div class="col-xl-6 col-lg-6 col-md-6 wow img-custom-anim-top" data-wow-duration="1.5s"
                 data-wow-delay="0.1s">
                <div class="shop-banner-items">
                    <div class="row g-4 align-items-center">
                        <div class="col-xl-5 col-lg-7 col-md-5">
                            <div class="shop-banner-content">
                                <span>LATEST DESIGn</span>
                                <h3>Book Cover Design</h3>
                                <a href="shop-details.html" class="theme-btn">Shop now</a>
                            </div>
                        </div>
                        <div class="col-xl-7 col-lg-5 col-md-7">
                            <div class="product-right-wrapper">
                                <div class="product-right-img">
                                    <img src="assets/img/product/product-1.png" alt="img">
                                    <div class="product-right-img-shape">
                                        <img src="assets/img/product/product-box-shape1.png" alt="img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-lg-6 col-md-6 wow img-custom-anim-top" data-wow-duration="1.5s"
                 data-wow-delay="0.2s">
                <div class="shop-banner-items bg-2">
                    <div class="row g-4 align-items-center">
                        <div class="col-xl-4 col-lg-7 col-md-4">
                            <div class="shop-banner-content">
                                <span>LATEST DESIGn</span>
                                <h3>Book Cover Design</h3>
                                <a href="shop-details.html" class="theme-btn">Shop now</a>
                            </div>
                        </div>
                        <div class="col-xl-8 col-lg-5 col-md-8">
                            <div class="product-right-wrapper">
                                <div class="product-right-img-2">
                                    <img src="assets/img/product/product-2.png" alt="img">
                                    <div class="product-right-img-shape-2">
                                        <img src="assets/img/product/product-box-shape2.png" alt="img">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- About Section Start -->
<section class="about-section fix section-padding section-bg">
    <div class="container">
        <div class="about-wrapper-3">
            <div class="row g-4 align-items-center">
                <div class="col-lg-6">
                    <div class="about-image-3 reveal">
                        <img src="assets/img/about/01.png" alt="img">
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="about-content">
                        <div class="section-title">
                            <div class="sub-title wow fadeInUp">
                                <span>about us</span>
                            </div>
                            <h2 class="split-text right">
                                Produce Stuning Printing <br>
                                For Your Business
                            </h2>
                        </div>
                        <p class="mt-3 mt-md-0 wow fadeInUp" data-wow-delay=".5s">
                            It is a long established fact that a reader will be distracted the readable content of a
                            page when looking at layout the point of using lorem the is Ipsum less normal distribution
                            of letters will be distracted the readable.
                        </p>
                        <div class="video-items">
                            <div class="video-thumb wow fadeInUp" data-wow-delay=".3s">
                                <img src="assets/img/about/video-bg.jpg" alt="img">
                                <div class="video-box">
                                    <a href="https://www.youtube.com/watch?v=Cn4G2lZ_g2I"
                                       class="video-btn ripple video-popup">
                                        <i class="fas fa-play"></i>
                                    </a>
                                </div>
                            </div>
                            <ul class="list wow fadeInUp" data-wow-delay=".5s">
                                <li>
                                    <i class="far fa-check-circle"></i>
                                    Perfect Detailing
                                </li>
                                <li>
                                    <i class="far fa-check-circle"></i>
                                    Completed Certification
                                </li>
                                <li>
                                    <i class="far fa-check-circle"></i>
                                    Save Your Budget
                                </li>
                                <li>
                                    <i class="far fa-check-circle"></i>
                                    Free Consultations
                                </li>
                            </ul>
                        </div>
                        <div class="about-author">
                            <a href="about.html" class="theme-btn wow fadeInUp" data-wow-delay=".3s">Discover More</a>
                            <div class="author-image wow fadeInUp" data-wow-delay=".5s">
                                <img src="assets/img/about/author.png" alt="author-img">
                                <div class="content">
                                    <span>Call to Expert</span>
                                    <h4><a href="tel:+88012345688">+880 (123) 456 88</a></h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Service Section Start -->
<section class="service-section fix section-padding">
    <div class="container">
        <div class="section-title text-center">
            <div class="sub-title wow fadeInUp">
                <span>our services</span>
            </div>
            <h2 class="split-text right">
                Explore Our All Catagories
            </h2>
        </div>
        <div class="row">
            <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="service-card-items">
                    <div class="service-thumb">
                        <img src="assets/img/service/01.png" alt="img">
                    </div>
                    <div class="service-content">
                        <h3><a href="service-details.html">Printing Service</a></h3>
                        <p>
                            There are many variations of passages of Lorem Ipsum available, but the majority have
                            suffered. There are many variations
                        </p>
                        <a href="service-details.html" class="link-btn">Read More <i
                                class="far fa-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay=".5s">
                <div class="service-card-items">
                    <div class="service-thumb">
                        <img src="assets/img/service/02.png" alt="img">
                    </div>
                    <div class="service-content">
                        <h3><a href="service-details.html">Digital Scaning</a></h3>
                        <p>
                            There are many variations of passages of Lorem Ipsum available, but the majority have
                            suffered. There are many variations
                        </p>
                        <a href="service-details.html" class="link-btn">Read More <i
                                class="far fa-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="service-card-items">
                    <div class="service-thumb">
                        <img src="assets/img/service/03.png" alt="img">
                    </div>
                    <div class="service-content">
                        <h3><a href="service-details.html">Design Services</a></h3>
                        <p>
                            There are many variations of passages of Lorem Ipsum available, but the majority have
                            suffered. There are many variations
                        </p>
                        <a href="service-details.html" class="link-btn">Read More <i
                                class="far fa-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 wow fadeInUp" data-wow-delay=".5s">
                <div class="service-card-items">
                    <div class="service-thumb">
                        <img src="assets/img/service/04.png" alt="img">
                    </div>
                    <div class="service-content">
                        <h3><a href="service-details.html">Brand Strategy</a></h3>
                        <p>
                            There are many variations of passages of Lorem Ipsum available, but the majority have
                            suffered. There are many variations
                        </p>
                        <a href="service-details.html" class="link-btn">Read More <i
                                class="far fa-long-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Shop Section Start -->
<section class="shop-section fix section-padding pt-0">
    <div class="container">
        <div class="section-title text-center">
            <div class="sub-title wow fadeInUp">
                <span>Features Product</span>
            </div>
            <h2 class="split-text right">
                Explore Features Product
            </h2>
        </div>
        <div class="product-header mt-4 mt-md-0">
            <ul class="nav">
                <li class="nav-item wow fadeInUp" data-wow-delay=".2s">
                    <a href="#Business" data-bs-toggle="tab" class="nav-link">
                        Business Cards
                    </a>
                </li>
                <li class="nav-item wow fadeInUp" data-wow-delay=".4s">
                    <a href="#Books" data-bs-toggle="tab" class="nav-link active">
                        Books & Prints
                    </a>
                </li>
                <li class="nav-item wow fadeInUp" data-wow-delay=".5s">
                    <a href="#Cloths" data-bs-toggle="tab" class="nav-link">
                        T-shirt & Cloths
                    </a>
                </li>
                <li class="nav-item wow fadeInUp" data-wow-delay=".6s">
                    <a href="#Card" data-bs-toggle="tab" class="nav-link">
                        Invitation Card
                    </a>
                </li>
            </ul>
        </div>
        <div class="tab-content">
            <div id="Business" class="tab-pane fade">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/01.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">-20%</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Product Price by Toggle</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/02.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Creative Life</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/03.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">Sale!</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Brochure Blue</a></h5>
                                <ul class="price-list">
                                    <li>$18.00 –
                                        <del>$27.00</del>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/04.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Catalogue Green</a></h5>
                                <ul class="price-list">
                                    <li>$15.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/05.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">Sold</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Brochure Yellow</a></h5>
                                <ul class="price-list">
                                    <li>$28.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/06.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Creative Life</a></h5>
                                <ul class="price-list">
                                    <li>$12.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/01.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">-20%</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Product Price by Toggle</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/02.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Creative Life</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="Books" class="tab-pane fade show active">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/01.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">-20%</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Product Price by Toggle</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/02.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Creative Life</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/03.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">Sale!</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Brochure Blue</a></h5>
                                <ul class="price-list">
                                    <li>$18.00 –
                                        <del>$27.00</del>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/04.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Catalogue Green</a></h5>
                                <ul class="price-list">
                                    <li>$15.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".2s">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/05.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">Sold</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Brochure Yellow</a></h5>
                                <ul class="price-list">
                                    <li>$28.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".4s">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/06.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Creative Life</a></h5>
                                <ul class="price-list">
                                    <li>$12.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".6s">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/01.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">-20%</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Product Price by Toggle</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/02.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Creative Life</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="Cloths" class="tab-pane fade">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/01.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">-20%</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Product Price by Toggle</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/02.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Creative Life</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/03.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">Sale!</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Brochure Blue</a></h5>
                                <ul class="price-list">
                                    <li>$18.00 –
                                        <del>$27.00</del>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/04.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Catalogue Green</a></h5>
                                <ul class="price-list">
                                    <li>$15.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/05.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">Sold</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Brochure Yellow</a></h5>
                                <ul class="price-list">
                                    <li>$28.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/06.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Creative Life</a></h5>
                                <ul class="price-list">
                                    <li>$12.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/01.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">-20%</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Product Price by Toggle</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/02.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Creative Life</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div id="Card" class="tab-pane fade">
                <div class="row">
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/01.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">-20%</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Product Price by Toggle</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/02.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Creative Life</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/03.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">Sale!</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Brochure Blue</a></h5>
                                <ul class="price-list">
                                    <li>$18.00 –
                                        <del>$27.00</del>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/04.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Catalogue Green</a></h5>
                                <ul class="price-list">
                                    <li>$15.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/05.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">Sold</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Brochure Yellow</a></h5>
                                <ul class="price-list">
                                    <li>$28.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/06.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Creative Life</a></h5>
                                <ul class="price-list">
                                    <li>$12.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/01.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                                <div class="offer-text">-20%</div>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Product Price by Toggle</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-3 col-lg-4 col-md-6">
                        <div class="shop-items style-2">
                            <div class="shop-image">
                                <img src="assets/img/shop/02.jpg" alt="img">
                                <ul class="product-icon d-grid justify-content-center align-items-center">
                                    <li>
                                        <a href="shop-cart.html"><i class="far fa-heart"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html">
                                            <i class="far fa-exchange"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="shop-details.html"><i class="far fa-eye"></i></a>
                                    </li>
                                    <li>
                                        <a href="shop-cart.html"><i class="fal fa-cart-plus"></i></a>
                                    </li>
                                </ul>
                            </div>
                            <div class="shop-content">
                                <h5><a href="shop-details.html">Creative Life</a></h5>
                                <ul class="price-list">
                                    <li>$16.00 – $26.00</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Cta  Section Start -->
<div class="cta-section fix bg-cover" style="background-image: url('assets/img/cta-bg.png');">
    <div class="container">
        <div class="cta-wrapper-2">
            <div class="content">
                <h2 class="split-text right">Ready To Get Started?</h2>
                <h3 class="wow fadeInUp" data-wow-delay=".5s">Printed and shipped on demand!</h3>
                <div class="button-items wow fadeInUp" data-wow-delay=".7s">
                    <a href="shop-details.html" class="theme-btn">Shop Now</a>
                    <a href="contact.html" class="theme-btn style-2">Contact Us</a>
                </div>
            </div>
            <div class="t-shit-image reveal fix">
                <img src="assets/img/cta-t-shirt.png" alt="img">
            </div>
        </div>
    </div>
</div>

<!-- Project Section Start -->
<section class="project-section fix section-padding pb-0">
    <div class="container">
        <div class="section-title-area">
            <div class="section-title">
                <div class="sub-title wow fadeInUp">
                    <span>Case studies section</span>
                </div>
                <h2 class="split-text right">
                    How Print-On-Demand <br>
                    Drop Shipping Works
                </h2>
            </div>
            <a href="project.html" class="theme-btn wow fadeInUp" data-wow-delay=".5s">All Projects</a>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-xl-3">
                <div class="row">
                    <div class="col-md-12">
                        <div class="project-image wow fadeInUp" data-wow-delay=".5s">
                            <img src="assets/img/project/06.jpg" alt="img">
                            <div class="portfolio-content">
                                <h3><a href="project-details.html">3d Genareted Cat</a></h3>
                                <h4>AI</h4>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-12 col-md-6">
                        <div class="row">
                            <div class="col-lg-6 col-md-6">
                                <div class="project-image wow fadeInUp" data-wow-delay=".3s">
                                    <img src="assets/img/project/04.jpg" alt="img">
                                    <div class="portfolio-content">
                                        <h3><a href="project-details.html">3d Genareted Cat</a></h3>
                                        <h4>AI</h4>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-6">
                                <div class="project-image wow fadeInUp" data-wow-delay=".3s">
                                    <img src="assets/img/project/05.jpg" alt="img">
                                    <div class="portfolio-content">
                                        <h3><a href="project-details.html">3d Genareted Cat</a></h3>
                                        <h4>AI</h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="project-image style-2 wow fadeInUp" data-wow-delay=".5s">
                    <img src="assets/img/project/16.jpg" alt="img">
                    <div class="portfolio-content">
                        <h3><a href="project-details.html">3d Genareted Cat</a></h3>
                        <h4>AI</h4>
                    </div>
                </div>
            </div>
            <div class="col-xl-3">
                <div class="project-image wow fadeInUp" data-wow-delay=".3s">
                    <img src="assets/img/project/17.jpg" alt="img">
                    <div class="portfolio-content">
                        <h3><a href="project-details.html">3d Genareted Cat</a></h3>
                        <h4>AI</h4>
                    </div>
                </div>
                <div class="project-image wow fadeInUp" data-wow-delay=".5s">
                    <img src="assets/img/project/18.jpg" alt="img">
                    <div class="portfolio-content">
                        <h3><a href="project-details.html">3d Genareted Cat</a></h3>
                        <h4>AI</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Pricing Section Start -->
<section class="pricing-section fix section-padding">
    <div class="pricing-shape">
        <img src="assets/img/pricing-shape.png" alt="img">
    </div>
    <div class="container">
        <div class="section-title text-center">
            <div class="sub-title wow fadeInUp">
                <span>PRICING & PLAN</span>
            </div>
            <h2 class="split-text right">
                Effective & Flexible <br> Pricing Plan
            </h2>
        </div>
        <div class="row">
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="pricing-single-items">
                    <div class="pricing-header">
                        <div class="post-head">Basic</div>
                        <p>Ideal for those who has small business.</p>
                        <h2>
                            $25000/ <sub>Year</sub>
                        </h2>
                    </div>
                    <ul class="price-list">
                        <li><i class="fas fa-check-circle"></i>3-5 days turnaround</li>
                        <li><i class="fas fa-check-circle"></i>
                            Native Development
                        </li>
                        <li><i class="fas fa-check-circle"></i>Task delivered one-by-one</li>
                        <li><i class="fas fa-check-circle"></i>Dedicated dashboard</li>
                        <li><i class="fas fa-check-circle"></i>
                            Updates via dashboard & slack
                        </li>
                        <li><i class="fas fa-check-circle"></i>
                            50k design & prints
                        </li>
                    </ul>
                    <div class="pricing-button">
                        <a href="pricing.html" class="theme-btn">choose pricing plan</a>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                <div class="pricing-single-items active">
                    <div class="pricing-header">
                        <div class="post-head">Pro Plus</div>
                        <p>Ideal for those who has small business.</p>
                        <h2>
                            $38000/ <sub>Year</sub>
                        </h2>
                    </div>
                    <ul class="price-list">
                        <li><i class="fas fa-check-circle"></i>3-5 days turnaround</li>
                        <li><i class="fas fa-check-circle"></i>
                            Native Development
                        </li>
                        <li><i class="fas fa-check-circle"></i>Task delivered one-by-one</li>
                        <li><i class="fas fa-check-circle"></i>Dedicated dashboard</li>
                        <li><i class="fas fa-check-circle"></i>
                            Updates via dashboard & slack
                        </li>
                        <li><i class="fas fa-check-circle"></i>
                            50k design & prints
                        </li>
                    </ul>
                    <div class="pricing-button">
                        <a href="pricing.html" class="theme-btn">choose pricing plan</a>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".7s">
                <div class="pricing-single-items">
                    <div class="pricing-header">
                        <div class="post-head">Custom</div>
                        <p>Best for large business</p>
                        <h2>
                            $50000/ <sub>Year</sub>
                        </h2>
                    </div>
                    <ul class="price-list">
                        <li><i class="fas fa-check-circle"></i>3-5 days turnaround</li>
                        <li><i class="fas fa-check-circle"></i>
                            Native Development
                        </li>
                        <li><i class="fas fa-check-circle"></i>Task delivered one-by-one</li>
                        <li><i class="fas fa-check-circle"></i>Dedicated dashboard</li>
                        <li><i class="fas fa-check-circle"></i>
                            Updates via dashboard & slack
                        </li>
                        <li><i class="fas fa-check-circle"></i>
                            50k design & prints
                        </li>
                    </ul>
                    <div class="pricing-button">
                        <a href="pricing.html" class="theme-btn">choose pricing plan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Testimonial Section Start -->
<section class="testimonial-section fix section-bg section-padding">
    <div class="container">
        <div class="section-title text-center">
            <div class="sub-title wow fadeInUp">
                <span>Our clients say</span>
            </div>
            <h2 class="split-text right">
                Here's What Our Users <br> Speak About Us
            </h2>
        </div>
        <div class="swiper testimonial-slider-3">
            <div class="swiper-wrapper">
                <div class="swiper-slide">
                    <div class="testimonial-box-items style-2">
                        <div class="client-info">
                            <div class="client-item">
                                <div class="client-img bg-cover"
                                     style="background-image: url('assets/img/testimonial/01.png');"></div>
                                <div class="content">
                                    <h4>Shikhon Islam</h4>
                                    <span>Web Designer</span>
                                </div>
                            </div>
                            <div class="star">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p>
                            Climb the mountain not to plant your flag but to embrace
                            the ways challenge, enjoy the air, and behold the. Climb it
                            see the world, not so the world can see you. Climb the mountain not to plant
                            the ways challenge, enjoy the air, and behold the.
                        </p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-box-items style-2">
                        <div class="client-info">
                            <div class="client-item">
                                <div class="client-img bg-cover"
                                     style="background-image: url('assets/img/testimonial/02.png');"></div>
                                <div class="content">
                                    <h4>Salman Ahmed</h4>
                                    <span>Web Designer</span>
                                </div>
                            </div>
                            <div class="star">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p>
                            Climb the mountain not to plant your flag but to embrace
                            the ways challenge, enjoy the air, and behold the. Climb it
                            see the world, not so the world can see you. Climb the mountain not to plant
                            the ways challenge, enjoy the air, and behold the.
                        </p>
                    </div>
                </div>
                <div class="swiper-slide">
                    <div class="testimonial-box-items style-2">
                        <div class="client-info">
                            <div class="client-item">
                                <div class="client-img bg-cover"
                                     style="background-image: url('assets/img/testimonial/01.png');"></div>
                                <div class="content">
                                    <h4>Shikhon Islam</h4>
                                    <span>Web Designer</span>
                                </div>
                            </div>
                            <div class="star">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                        </div>
                        <p>
                            Climb the mountain not to plant your flag but to embrace
                            the ways challenge, enjoy the air, and behold the. Climb it
                            see the world, not so the world can see you. Climb the mountain not to plant
                            the ways challenge, enjoy the air, and behold the.
                        </p>
                    </div>
                </div>
            </div>
            <div class="swiper-dot mt-5">
                <div class="dot"></div>
            </div>
        </div>
    </div>
</section>

<!-- Faq Section Start -->
<section class="faq-section fix section-padding">
    <div class="container">
        <div class="faq-wrapper">
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="faq-image-2">
                        <div class="faq-img reveal fix">
                            <img src="assets/img/faq/03.jpg" alt="img">
                            <a href="https://www.youtube.com/watch?v=Cn4G2lZ_g2I" class="video-btn ripple video-popup">
                                <i class="fas fa-play"></i>
                            </a>
                        </div>
                        <div class="faq-img-2 wow img-custom-anim-top" data-wow-duration="1.5s" data-wow-delay="0.1s">
                            <img src="assets/img/faq/04.jpg" alt="img">
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="faq-content">
                        <div class="section-title">
                            <div class="sub-title wow fadeInUp">
                                <span>FREQUENTLY ASKED QUESTION</span>
                            </div>
                            <h2 class="split-text right">
                                What Our Clients Ask
                                About Printnow
                            </h2>
                        </div>
                        <div class="faq-accordion mt-3 mt-md-0">
                            <div class="accordion" id="accordion">
                                <div class="accordion-item mb-4 wow fadeInUp" data-wow-delay=".3s">
                                    <h5 class="accordion-header">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                                            <span>1.</span> I'm a total beginner. Can I still follow along?
                                        </button>
                                    </h5>
                                    <div id="faq1" class="accordion-collapse show" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            It is a long established fact that a reader will be distr acted bioiiy the
                                            rea dablea content of a page when looking at its layout Thoiie point of the
                                            most useful that is so beauiful
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item mb-4 wow fadeInUp" data-wow-delay=".5s">
                                    <h5 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false"
                                                aria-controls="faq2">
                                            <span>2.</span>What Let your interior tell your story?
                                        </button>
                                    </h5>
                                    <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            It is a long established fact that a reader will be distr acted bioiiy the
                                            rea dablea content of a page when looking at its layout Thoiie point of the
                                            most useful that is so beauiful
                                        </div>
                                    </div>
                                </div>
                                <div class="accordion-item wow fadeInUp" data-wow-delay=".7s">
                                    <h5 class="accordion-header">
                                        <button class="accordion-button collapsed" type="button"
                                                data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false"
                                                aria-controls="faq3">
                                            <span>3.</span> What do Logical Drives do?
                                        </button>
                                    </h5>
                                    <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordion">
                                        <div class="accordion-body">
                                            It is a long established fact that a reader will be distr acted bioiiy the
                                            rea dablea content of a page when looking at its layout Thoiie point of the
                                            most useful that is so beauiful
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Good Quality Section Start -->
<section class="good-quality-section fix section-padding bg-cover"
         style="background-image: url('assets/img/feature-printing-bg.jpg');">
    <div class="container">
        <div class="good-quality-wrapper">
            <div class="row g-4">
                <div class="col-lg-7 wow fadeInUp" data-wow-delay=".3s">
                    <div class="quality-image reveal fix">
                        <img src="assets/img/quality.png" alt="img">
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="good-quality-content">
                        <div class="section-title">
                            <div class="sub-title wow fadeInUp">
                                <span>QUALITY AT ITS BEST</span>
                            </div>
                            <h2 class="split-text right">
                                What do we mean by <br> Good Quality ?
                            </h2>
                        </div>
                        <p class="mt-3 mt-md-0 wow fadeInUp" data-wow-delay=".5s">
                            There are many variations of passages of Lorem Ipsum available <br> but the majority have
                            suffered. There are many variations
                        </p>
                        <div class="list-item">
                            <ul class="wow fadeInUp" data-wow-delay=".3s">
                                <li><i class="far fa-check"></i> Precise Sizing</li>
                                <li><i class="far fa-check"></i> Accurate Colors</li>
                                <li><i class="far fa-check"></i> Durable Material</li>
                            </ul>
                            <ul class="wow fadeInUp" data-wow-delay=".5s">
                                <li><i class="far fa-check"></i> Edge Perfection</li>
                                <li><i class="far fa-check"></i> Attention to Details</li>
                                <li><i class="far fa-check"></i> Durable Material</li>
                            </ul>
                        </div>
                        <a href="faq.html" class="theme-btn wow fadeInUp" data-wow-delay=".3s">Request a Quote</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How Works Section Start -->
<section class="how-works-section fix section-padding">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-xl-3 col-lg-4 col-md-6">
                <div class="how-works-content">
                    <h2 class="split-text right">How It Works ?</h2>
                    <p class="wow fadeInUp" data-wow-delay=".3s">Let Us Show You How Your <br> Product Come To Life.</p>
                    <a href="contact.html" class="theme-btn wow fadeInUp" data-wow-delay=".5s">Get started</a>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                <div class="how-work-items">
                    <div class="thumb">
                        <img src="assets/img/process-icon/01.png" alt="img">
                    </div>
                    <div class="content">
                        <h4>Add your shirt design</h4>
                        <p>Let us show you how your product come to life.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                <div class="how-work-items">
                    <div class="thumb">
                        <img src="assets/img/process-icon/02.png" alt="img">
                    </div>
                    <div class="content">
                        <h4>Add your shirt design</h4>
                        <p>Let us show you how your product come to life.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".7s">
                <div class="how-work-items">
                    <div class="thumb">
                        <img src="assets/img/process-icon/03.png" alt="img">
                    </div>
                    <div class="content">
                        <h4>Add your shirt design</h4>
                        <p>Let us show you how your product come to life.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- News Section Start -->
<section class="news-section fix section-padding pt-0">
    <div class="container">
        <div class="section-title text-center">
            <div class="sub-title wow fadeInUp">
                <span>Leatest News & Blog</span>
            </div>
            <h2 class="split-text right">
                Leatest News & Blog
            </h2>
        </div>
        <div class="row">
            <div class="col-xl-4 col-lg-6">
                <div class="single-news-style-1 reveal fix">
                    <div class="news-image">
                        <img src="assets/img/news/01.jpg" alt="news-img">
                        <div class="post-cat">
                            <a href="news-details.html" class="cat-name">Design</a>
                        </div>
                    </div>
                    <div class="news-content">
                        <div class="author-item mb-3">
                            <ul>
                                <li><i class="fal fa-calendar-alt"></i>Nov 12, 2025</li>
                            </ul>
                            <div class="post-author d-flex align-items-center">
                                <img src="assets/img/news/author.png" alt="author-img">
                                <p>Salman Ahmed</p>
                            </div>
                        </div>
                        <h3>
                            <a href="news-details.html">
                                Easy and Most Powerful Server and Platform
                            </a>
                        </h3>
                        <p>
                            Praesentium voluptatum deleniti atque
                            corrupti quos dol quas molestias
                        </p>
                        <a href="news-details.html" class="link-btn">
                            Read More<i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6">
                <div class="single-news-style-1 reveal fix">
                    <div class="news-image">
                        <img src="assets/img/news/02.jpg" alt="news-img">
                        <div class="post-cat">
                            <a href="news-details.html" class="cat-name">Print</a>
                        </div>
                    </div>
                    <div class="news-content">
                        <div class="author-item mb-3">
                            <ul>
                                <li><i class="fal fa-calendar-alt"></i>Jan 31, 2025</li>
                            </ul>
                            <div class="post-author d-flex align-items-center">
                                <img src="assets/img/news/author.png" alt="author-img">
                                <p>David L. Davis</p>
                            </div>
                        </div>
                        <h3>
                            <a href="news-details.html">
                                Start Stunning Printing For Your Business
                            </a>
                        </h3>
                        <p>
                            Praesentium voluptatum deleniti atque
                            corrupti quos dol quas molestias
                        </p>
                        <a href="news-details.html" class="link-btn">
                            Read More<i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-xl-4 col-lg-6">
                <div class="single-news-style-1 reveal fix">
                    <div class="news-image">
                        <img src="assets/img/news/03.jpg" alt="news-img">
                        <div class="post-cat">
                            <a href="news-details.html" class="cat-name">Business</a>
                        </div>
                    </div>
                    <div class="news-content">
                        <div class="author-item mb-3">
                            <ul>
                                <li><i class="fal fa-calendar-alt"></i>Nov 25, 2025</li>
                            </ul>
                            <div class="post-author d-flex align-items-center">
                                <img src="assets/img/news/author.png" alt="author-img">
                                <p>David L. Davis</p>
                            </div>
                        </div>
                        <h3>
                            <a href="news-details.html">
                                Guaranteed Repeatability Without Having to
                            </a>
                        </h3>
                        <p>
                            Praesentium voluptatum deleniti atque
                            corrupti quos dol quas molestias
                        </p>
                        <a href="news-details.html" class="link-btn">
                            Read More<i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Brand Section Start -->
<div class="brand-section fix section-padding pt-0">
    <div class="container">
        <div class="brand-wrapper">
            <h6 class="text-center wow fadeInUp" data-wow-delay=".3s">Clients Sponser Products</h6>
            <div class="swiper brand-slider">
                <div class="swiper-wrapper">
                    <div class="swiper-slide">
                        <div class="brand-image text-center">
                            <img src="assets/img/brand/brand-logo-1.png" alt="brand-img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-image text-center">
                            <img src="assets/img/brand/brand-logo-2.png" alt="brand-img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-image text-center">
                            <img src="assets/img/brand/brand-logo-3.png" alt="brand-img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-image text-center">
                            <img src="assets/img/brand/brand-logo-4.png" alt="brand-img">
                        </div>
                    </div>
                    <div class="swiper-slide">
                        <div class="brand-image text-center">
                            <img src="assets/img/brand/brand-logo-5.png" alt="brand-img">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Cta Section Start -->
<section class="cta-section-3">
    <div class="container">
        <div class="cta-wrapper-3 bg-cover" style="background-image: url('assets/img/cta-bg-3.jpg');">
            <div class="cta-content">
                <h2 class="split-text right">
                    Ready to Create Some <br>
                    Custome Products?
                </h2>
                <a href="contact.html" class="theme-btn wow fadeInUp" data-wow-delay=".5s">Contact Us</a>
            </div>
            <div class="cta-shape reveal fix">
                <img src="assets/img/cta-2-shape2.png" alt="img">
            </div>
        </div>
    </div>
</section>

<!-- Footer Section Start -->
@include("layouts.footer")

@include("layouts.js")
</body>
</html>
