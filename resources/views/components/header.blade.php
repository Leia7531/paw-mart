<!-- Start Header Area -->
<header class="header-section d-none d-xl-block shadow-sm">
    <div class="header-wrapper">
        <div class="header-bottom section-fluid sticky-header sticky-color--white">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 d-flex align-items-center justify-content-between">
                        <!-- Start Header Logo -->
                        <div class="header-logo">
                            <div class="logo">
                                <a href="{{ route('home') }}"><img src="assets/images/logo/logoo.png" alt=""></a>
                            </div>
                        </div>
                        <!-- End Header Logo -->

                        <!-- Start Header Main Menu -->
                        <div class="main-menu menu-color--black menu-hover-color--pink">
                            @csrf
                            <nav>
                                <ul>
                                    <li>
                                        <a class="active main-menu-link" href="{{ route('home') }}">Home </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('shop') }}">Shop </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('aboutus') }}">About Us</a>
                                    </li>
                                    <li>
                                        <a href="{{ route('contact-us') }}">Contact Us</a>
                                    </li>

                                    @guest
                                        <li>
                                            <a href="{{ route('register') }}">Register </a>
                                        </li>
                                        <li>
                                            <a href="{{ route('login') }}">Login</a>
                                        </li>
                                    @endguest

                                    @auth
                                        <li>
                                            <form id="logout-form" action="{{ route('logout') }}" method="POST"
                                                style="display: none;">
                                                @csrf
                                            </form>
                                            <a href="#"
                                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                                Logout
                                            </a>
                                        <li>
                                            <a href="{{ route('ordershistory') }}">Order History</a>
                                        </li>
                                    @endauth
                                </ul>
                            </nav>
                        </div>
                        <!-- End Header Main Menu Start -->


                        <!-- Start Header Action Link -->
                        <ul class="header-action-link action-color--black action-hover-color--pink">
                            <li>
                                <a href="#search">
                                    <i class="icon-magnifier"></i>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('wishlist') }}">
                                    <i class="icon-heart"></i>
                                    <span class="item-count" id="wishlist-count">
                                        {{ Auth::check() ? \App\Models\WishList::where('user_id', Auth::id())->first()?->wishlistItems->count() ?? 0 : 0 }}
                                    </span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('cart') }}">
                                    <i class="icon-bag"></i>
                                    <span class="item-count" id="cart-count">
                                        {{ Auth::check() ? \App\Models\Cart::where('user_id', Auth::id())->first()?->cartItems->count() ?? 0 : 0 }}
                                    </span>
                                </a>
                            </li>
                        </ul>
                        <!-- End Header Action Link -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
<!-- Start Header Area -->
