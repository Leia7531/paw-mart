<x-layout>
    <!-- Start Hero Slider Section-->
    <div class="hero-slider-section z-index-1 top-0">
        <!-- Slider main container -->

        <!-- Additional required wrapper -->
        <div class="swiper-wrapper">
            <!-- Start Hero Single Slider Item -->
            <div class="hero-single-slider-item swiper-slide">
                <!-- Hero Slider Image -->
                <div class="hero-slider-bg">
                    <img src="assets/images/hero-slider/home-1/backgroundHome.png" alt="">
                </div>
                <!-- Hero Slider Content -->
                <div class="hero-slider-wrapper">
                    <div class="container">
                        <div class="row">
                            <div class="col-auto">
                                <div class="hero-slider-content">
                                    <h4 class="subtitle">A mart with everything your pet needs</h4>
                                    <h2 class="title">Treats, toys, and all the pawsome things, <br> because your pet
                                        deserves the best </h2>
                                    <a href="{{ route('shop') }}" class="btn btn-lg btn-outline-pink">Visit our shop</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- End Hero Single Slider Item -->

        </div>


    </div>
    <!-- End Hero Slider Section-->

    <!-- Start Service Section -->
    <div class="service-promo-section section-top-gap-100">
        <div class="service-wrapper">
            <div class="container">
                <div class="row">
                    <!-- Start Service Promo Single Item -->
                    <div class="col-lg-3 col-sm-6 col-12">
                        <div class="service-promo-single-item" data-aos="fade-up" data-aos-delay="0">
                            <div class="image">
                                <img src="assets/images/icons/service-promo-1.png">
                            </div>
                            <div class="content">
                                <h6 class="title">FAST DELIVERY</h6>
                                <p>At your doorstep within
                                    24 hours, and only for 10% tax
                                    to anywhere in Lebanon!
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- End Service Promo Single Item -->
                    <!-- Start Service Promo Single Item -->
                    <div class="col-lg-3 col-sm-6 col-12">
                        <div class="service-promo-single-item" data-aos="fade-up" data-aos-delay="200">
                            <div class="image">
                                <img src="assets/images/icons/service-promo-2.png" alt="">
                            </div>
                            <div class="content">
                                <h6 class="title">BY CASH</h6>
                                <p>Pay with ease, we accept
                                    cash on delivery across
                                    Lebanon </p>
                            </div>
                        </div>
                    </div>
                    <!-- End Service Promo Single Item -->
                    <!-- Start Service Promo Single Item -->
                    <div class="col-lg-3 col-sm-6 col-12">
                        <div class="service-promo-single-item" data-aos="fade-up" data-aos-delay="400">
                            <div class="image">
                                <img src="assets/images/icons/service-promo-3.png" alt="">
                            </div>
                            <div class="content">
                                <h6 class="title">QUALITY GUARANTEE</h6>
                                <p>Shop with confidence, we
                                    guarantee the highest quality
                                    for all our products</p>
                            </div>
                        </div>
                    </div>
                    <!-- End Service Promo Single Item -->
                    <!-- Start Service Promo Single Item -->
                    <div class="col-lg-3 col-sm-6 col-12">
                        <div class="service-promo-single-item" data-aos="fade-up" data-aos-delay="600">
                            <div class="image">
                                <img src="assets/images/icons/service-promo-4.png" alt="">
                            </div>
                            <div class="content">
                                <h6 class="title">NO RETURNS</h6>
                                <p>All sales final, shop with
                                    confidence, we offer quality
                                    you can trust!
                                </p>
                            </div>
                        </div>
                    </div>
                    <!-- End Service Promo Single Item -->
                </div>
            </div>
        </div>
    </div>
    <!-- End Service Section -->

    <!-- Start Product Default Slider Section -->
    <div class="product-default-slider-section section-top-gap-100 section-fluid">
        <!-- Start Section Content Text Area -->
        <div class="section-title-wrapper section-top-gap-100 section-fluid" data-aos="fade-up" data-aos-delay="0">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-content-gap">
                            <div class="secton-content">
                                <h3 class="section-title">Browse By Category</h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Start Section Content Text Area -->
    </div>

    <!-- Start Banner Section -->
    <div class="banner-section section-top-gap-100 section-fluid">
        <div class="banner-wrapper">
            <div class="container-fluid">
                <div class="row">
                    <!-- Start Banner Single Item -->
                    @foreach ($categories as $category)
                        <div class="col-lg-3 col-sm-6 mb-6">
                            <div class="banner-single-item banner-style-2 banner-animation img-responsive"
                                data-aos="fade-up" data-aos-delay="0">
                                <div class="image">
                                    <img src="{{ asset('storage/' . $category->image) }}" alt="">
                                </div>
                                <div class="content">
                                    <h4 class="title">{{ $category->name }}</h4>
                                    <a href="{{ route('shop', ['categories' => $category->id]) }}"
                                        class="link-text"><span>Shop
                                            now</span></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                    <!-- End Banner Single Item -->
                </div>

            </div>
        </div>
    </div>
    <!-- End Banner Section -->





    <div class="container-fluid">
        <div class="row">
            {{-- <div class="col-3">
               <img src="assets/images/banner/catsShape.png" alt="">
            </div> --}}

            <div class="col-12">
                <br><br><br><br>
                <br><br><br><br>


                <h4 class="subtitle">The smartest and easiest way to shop for your adorable pet</h4>
                <h2 class="title">Enjoy a fun,easy experience with good quality, best offers, and fast deliver-all
                    in one place!</h2>
                <h3 class="section-title">Below are frequently asked questions, you may find the answer for yourself
                </h3>
                <p>Do you offer eco-friendly or natural products for pets? <br>
                    Yes, we do! We’re proud to offer a selection of eco-friendly and natural products, including
                    organic treats, biodegradable waste bags, sustainable toys, and eco-conscious grooming supplies.
                    Our goal is to help you care for your pet while also making choices that are kind to the
                    environment. Look for the “eco-friendly” badge on products in-store and online, or ask our staff
                    for recommendations.</p>

                <a href="{{ route('aboutus') }}" class="btn btn-lg btn-outline-pink">Learn More!</a>


            </div>

        </div>

    </div>




    <!-- Start Instagramr Section -->
    <div class="instagram-section section-top-gap-100 section-inner-bg">
        <div class="instagram-wrapper" data-aos="fade-up" data-aos-delay="0">
            <div class="section-title-wrapper" data-aos="fade-up" data-aos-delay="0">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="section-content-gap">
                                <div class="secton-content">
                                    <h3 class="section-title">Browse By Pet</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="container">
                    <div class="row">
                        <div id="instagramFeed" class="d-flex justify-content-center align-items-center gap-3">
                            @foreach ($species as $specie)
                                <a href="{{ route('shop', ['species' => $specie->id]) }}" target="_blank"
                                    class="instagram-image-link float-left banner-animation">

                                    <img src="{{ asset('storage/' . $specie->image) }}" alt="">
                                </a>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Instagramr Section -->
    <br><br><br><br>
    <br><br><br><br>

</x-layout>
