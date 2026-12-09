<!-- filepath: c:\my_first\resources\views\components\mobile-header.blade.php -->
<div
    class="mobile-header mobile-header-bg-color--golden section-fluid d-lg-block d-xl-none p-sticky sticky-top shadow-sm">
    <div class="container">
        <div class="row align-items-center justify-content-between">
            <!-- Start Mobile Left Side -->
            <div class="col-auto">
                <a href="{{ route('home') }}" class="mobile-logo">
                    <img src="{{ asset('assets/images/logo/logoo.png') }}" alt="Logo" class="img-fluid"
                        style="width: 100px;">
                </a>
            </div>
            <!-- End Mobile Left Side -->

            <!-- Start Mobile Right Side -->
            <div class="col-auto">
                <ul class="header-action-link d-flex align-items-center gap-3">
                    <!-- Search Icon -->
                    <li>
                        <a href="#search" class="mobile-search-icon">
                            <i class="icon-magnifier"></i>
                        </a>
                    </li>

                    <!-- Wishlist Icon -->
                    <li>
                        <a href="{{ route('wishlist') }}" class="mobile-wishlist-icon position-relative">
                            <i class="icon-heart"></i>
                            <span
                                class="item-count position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                id="wishlist-count">
                                {{ Auth::check() ? \App\Models\WishList::where('user_id', Auth::id())->first()?->wishlistItems->count() ?? 0 : 0 }}
                            </span>
                        </a>
                    </li>

                    <!-- Cart Icon -->
                    <li>
                        <a href="{{ route('cart') }}" class="mobile-cart-icon position-relative">
                            <i class="icon-bag"></i>
                            <span
                                class="item-count position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
                                id="cart-count">
                                {{ Auth::check() ? \App\Models\Cart::where('user_id', Auth::id())->first()?->cartItems->count() ?? 0 : 0 }}
                            </span>
                        </a>
                    </li>

                    <!-- User Account Icon -->
                    @if (Auth::check())
                        <li>
                            <a href="{{ route('logout') }}"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                                class="mobile-user-icon">
                                <i class="icon-user"></i>
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                                @csrf
                            </form>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('login') }}" class="mobile-user-icon">
                                <i class="icon-user"></i>
                            </a>
                        </li>
                    @endif
                </ul>
            </div>
            <!-- End Mobile Right Side -->
        </div>
    </div>
</div>
