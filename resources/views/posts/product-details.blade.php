<!-- filepath: c:\my_first\resources\views\posts\product-details.blade.php -->
<x-layout>
    <style>
        .badges {
            margin-top: 10px;
        }

        .badge {
            display: inline-block;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 600;
            border-radius: 12px;
            margin-right: 5px;
        }

        .badge-category {
            background-color: #D63384;
            color: #fff;
        }

        .badge-species {
            background-color: #BBAABB;
            color: #fff;
        }

        .product-stock-in {
            color: #6610F2;
            font-weight: bold;
        }

       
        .product-stock-in {
    color: green;
    font-weight: bold;
}

.product-stock-out {
    color: red;
    font-weight: bold;
}
 */
    </style>
    <!-- filepath: c:\my_first\resources\views\posts\product-details.blade.php -->
    <main class="py-3 px-5 mx-auto max-w-screen-lg">
        <x-breadcrumb :breadcrumbs="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Shop', 'url' => route('shop')],
            ['label' => $product->name, 'url' => '#'],
        ]" />

        <!-- Product Details Section -->
        <div class="product-details-section">
            <div class="container">
                <div class="row">
                    <!-- Product Image -->
                    <div class="col-lg-6">
                        <div class="product-details-gallery">
                            <div class="product-large-image">
                                <img class="img-fluid" src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}">
                            </div>
                        </div>
                    </div>

                    <!-- Product Content -->
                    <div class="col-lg-6">
                        <div class="product-details-content">
                            <h3 class="title">{{ $product->name }}</h3>
                            <div class="badges mb-3">
                                <span class="badge badge-dark badge-category">{{ $product->category->name }}</span>
                                <span class="badge badge-info badge-species">{{ $product->species->name }}</span>
                            </div>
                            <p class="price">${{ $product->price }}</p>
                            <p class="description">{{ $product->description }}</p>

                            <!-- Add to Cart -->
                            <div class="product-details-variable">
                                <div class="variable-single-item">
                                    <span>Quantity</span>
                                    <input type="number" id="quantity" value="1" min="1"
                                        max="{{ $product->quantity }}">
                                </div>
                                <div class="product-add-to-cart-btn">
                                    <button class="btn btn-md btn-pink" onclick="addToCart({{ $product->id }})">Add
                                        to Cart</button>
                                    <button class="btn btn-md btn-pink"
                                        onclick="addToWishlist({{ $product->id }})">Add to Wish-list</button>
                                </div>
                            </div>

                            <!-- Stock Status -->
                            <p>
                                <span class="{{ $product->quantity > 0 ? 'product-stock-in' : 'product-stock-out' }}">
                                    {{ $product->quantity > 0 ? 'In Stock' : 'Out of Stock' }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Related Products -->
                <div class="related-products section-top-gap-100">
                    <h4 class="title">Related Products</h4>
                    <div class="row">
                        @foreach ($relatedProducts as $relatedProduct)
                            <div class="col-xl-3 col-sm-6 col-12">
                                @include('posts.components.product-card', [
                                    'product' => $relatedProduct,
                                ])
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </main>

    @push('scripts')
        <script>
            function addToCart(productId) {
                const quantity = document.getElementById('quantity').value;
                $.ajax({
                    url: "{{ route('cart.store') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: productId,
                        quantity: quantity
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            confirmButtonColor: '#b19361',
                        });
                        updateCounts();
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON.message || 'Failed to add product to cart.',
                            confirmButtonColor: '#b19361',
                        });
                    }
                });
            }

            function addToWishlist(productId) {
                $.ajax({
                    url: "{{ route('wishlist.add') }}",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        product_id: productId
                    },
                    success: function(response) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            confirmButtonColor: '#b19361',
                        });
                        updateCounts();
                    },
                    error: function(xhr) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: xhr.responseJSON.message || 'Failed to add product to wishlist.',
                            confirmButtonColor: '#b19361',
                        });
                    }
                });
            }
        </script>
    @endpush
</x-layout>
