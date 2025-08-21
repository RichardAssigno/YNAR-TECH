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

<!-- Shop Cart Section Start -->
<section class="cart-section section-padding">
    <div class="container">
        <div class="main-cart-wrapper">
            <div class="row">
                <div class="col-12">
                    <div class="cart-wrapper">
                        <div class="cart-items-wrapper">
                            <table>
                                <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th>Remove</th>
                                </tr>
                                </thead>
                                <tbody>
                                <tr class="cart-item">
                                    <td class="cart-item-info">
                                        <img src="assets/img/product/cart.jpg" alt="Image">
                                    </td>
                                    <td class="cart-item-price">
                                        $ <span class="base-price">325.00</span>
                                    </td>
                                    <td>
                                        <div class="cart-item-quantity">
                                            <span class="cart-item-quantity-amount"></span>
                                            <div class="cart-item-quantity-controller">
                                                <a href="#0" class="cart-increment">
                                                    <i class="far fa-caret-up"></i>
                                                </a>
                                                <a href="#0" class="cart-decrement">
                                                    <i class="far fa-caret-down"></i>
                                                </a>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="cart-item-price">
                                        $ <span class="total-price"></span>
                                    </td>
                                    <td class="cart-item-remove">
                                        <a href="#0">
                                            <i class="fas fa-times"></i>
                                        </a>
                                    </td>
                                </tr>

                                </tbody>
                            </table>
                        </div>
                        <div class="cart-wrapper-footer">
                            <form action="https://modinatheme.com/html/printnow-html/shop-cart.html">
                                <input type="text" name="promo-code" id="promoCode" placeholder="Promo code">
                                <button type="submit" class="theme-btn">
                                    <span>Apply Code</span>
                                </button>
                            </form>
                            <a href="shop-cart.html" class="theme-btn">
                                <span>Update Cart</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-6"></div>
                <div class="col-xl-6">
                    <div class="cart-pragh-box">
                        <div class="cart-graph">
                            <h4>Cart Total</h4>
                            <ul>
                                <li>
                                    <span>Subtotal</span>
                                    <span>$510.00</span>
                                </li>
                                <li>
                                    <span>Shipping</span>
                                    <span>$10</span>
                                </li>
                                <li>
                                    <span>Total</span>
                                    <span>$510.00</span>
                                </li>
                            </ul>
                            <div class="chck">
                                <a href="checkout.html" class="theme-btn">
                                    <span>Checkout</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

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
            <div class="cta-shape wow fadeInUp" data-wow-delay=".3s">
                <img src="assets/img/cta-2-shape2.png" alt="img">
            </div>
        </div>
    </div>
</section>


<!-- Footer Section Start -->
@include("layouts.footer")


@include("layouts.js")
</body>

<!-- Mirrored from modinatheme.com/html/printnow-html/contact.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 20 Aug 2025 11:15:57 GMT -->
</html>
