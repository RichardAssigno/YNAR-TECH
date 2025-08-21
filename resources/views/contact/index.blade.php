<!DOCTYPE html>
<html lang="en">
<!--<< Header Area >>-->

<!-- Mirrored from modinatheme.com/html/printnow-html/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 20 Aug 2025 11:15:56 GMT -->
<head>
    @include("layouts.header")
    <!-- ======== Page title ============ -->
    @include("layouts.css")
</head>

<body>

@include("layouts.loader")


@include("layouts.entetepages")

@include("layouts.slidepage")

<!-- Contact Info Section Start -->
<section class="contact-page-wrap section-padding">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4 col-md-6 col-12">
                <div class="single-contact-card card1">
                    <div class="top-part">
                        <div class="icon">
                            <i class="fal fa-envelope"></i>
                        </div>
                        <div class="title">
                            <h4>Email Address</h4>
                            <span>Sent mail asap anytime</span>
                        </div>
                    </div>
                    <div class="bottom-part">
                        <div class="info">
                            <p><a href="https://modinatheme.com/cdn-cgi/l/email-protection" class="__cf_email__"
                                  data-cfemail="e68f888089a6839e878b968a83c885898b">[email&#160;protected]</a></p>
                            <p><a href="https://modinatheme.com/cdn-cgi/l/email-protection" class="__cf_email__"
                                  data-cfemail="bdd7d2dfcefdd8c5dcd0cdd1d893ded2d0">[email&#160;protected]</a></p>
                        </div>
                        <div class="icon">
                            <i class="fal fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12">
                <div class="single-contact-card card2">
                    <div class="top-part">
                        <div class="icon">
                            <i class="fal fa-phone"></i>
                        </div>
                        <div class="title">
                            <h4>Phone Number</h4>
                            <span>call us asap anytime</span>
                        </div>
                    </div>
                    <div class="bottom-part">
                        <div class="info">
                            <p>098-098-098-09</p>
                            <p>+(098) 098-098-765</p>
                        </div>
                        <div class="icon">
                            <i class="fal fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-12">
                <div class="single-contact-card card3">
                    <div class="top-part">
                        <div class="icon">
                            <i class="fal fa-map-marker-alt"></i>
                        </div>
                        <div class="title">
                            <h4>Office Address</h4>
                            <span>Sent mail asap anytime</span>
                        </div>
                    </div>
                    <div class="bottom-part">
                        <div class="info">
                            <p>B2, Miranda City Tower</p>
                            <p>New York, US</p>
                        </div>
                        <div class="icon">
                            <i class="fal fa-arrow-right"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section Start -->
<section class="contact-section-2 fix section-padding pt-0">
    <div class="container">
        <div class="contact-form-items">
            <div class="title text-center">
                <h2 class="split-text right">Let’s Get in Touch</h2>
                <p>Your email address will not be published. Required fields are marked *</p>
            </div>
            <form action="https://modinatheme.com/html/printnow-html/contact.php" id="contact-form" method="POST">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="form-clt">
                            <input type="text" name="name" id="name" placeholder="Your Name*">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="form-clt">
                            <input type="text" name="email" id="email" placeholder="Your Email*">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-clt">
                            <input type="text" name="text" id="text" placeholder="Website*">
                        </div>
                    </div>
                    <div class="col-lg-12">
                        <div class="form-clt">
                            <textarea name="message" id="message" placeholder="Write Message*"></textarea>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <button type="submit" class="theme-btn">
                            SEND YOUR MEASSAGE
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- Map Section Start -->
<div class="office-google-map-wrapper wow fadeInUp">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d6678.7619084840835!2d144.9618311901502!3d-37.81450084255415!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6ad642b4758afc1d%3A0x3119cc820fdfc62e!2sEnvato!5e0!3m2!1sen!2sbd!4v1641984054261!5m2!1sen!2sbd"
        style="border:0;" allowfullscreen="" loading="lazy"></iframe>
</div>

<!-- Footer Section Start -->
@include("layouts.footer")

@include("layouts.js")
</body>

<!-- Mirrored from modinatheme.com/html/printnow-html/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 20 Aug 2025 11:15:57 GMT -->
</html>
