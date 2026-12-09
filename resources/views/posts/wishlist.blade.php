<!-- filepath: c:\my_first\resources\views\posts\wishlist.blade.php -->
<x-layout>
    <main class="py-8 px-4 mx-auto max-w-screen-lg">
        <x-breadcrumb :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Wishlist', 'url' => route('wishlist')]]" />

        @if ($wishlist && $wishlist->wishlistItems->isNotEmpty())
            <!-- Wishlist Section -->
            <div class="wishlist-section">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Product</th>
                                <th scope="col">Price</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($wishlist->wishlistItems as $item)
                                <tr>
                                    <!-- Product Column -->
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                                alt="{{ $item->product->name }}" class="img-thumbnail me-3"
                                                style="width: 60px; height: 60px; object-fit: cover;">
                                            <span>{{ $item->product->name }}</span>
                                        </div>
                                    </td>

                                    <!-- Price Column -->
                                    <td>${{ $item->product->price }}</td>

                                    <!-- Actions Column -->
                                    <td>
                                        <div class="d-flex gap-2">
                                            <!-- Remove from Wishlist -->
                                            <form action="{{ route('wishlist.remove', $item->id) }}" method="POST"
                                                class="d-inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-pink btn-sm">
                                                    <i class="icon-trash"></i> Remove
                                                </button>
                                            </form>

                                            <!-- Move to Cart -->
                                            <form action="{{ route('cart.store') }}" method="POST"
                                                class="d-inline-block">
                                                @csrf
                                                {{-- <input type="hidden" name="product_id"
                                                    value="{{ $item->product->id }}">
                                                <input type="hidden" name="quantity" value="1">
                                                {{-- <div class="product-add-to-cart-btn">
                                                    <i><button class="btn btn-md btn-pink" onclick="addToCart({{ $item->id }})">Add
                                                        to Cart</button></i> --}}
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <!-- Empty Wishlist Section -->
            <div class="empty-wishlist-section section-fluid">
                <div class="emptywishlist-wrapper text-center">
                    <div class="image">
                        <img class="img-fluid" src="{{ asset('assets/images/emprt-cart/wish.jpg') }}" alt="Empty Wishlist">
                    </div>
                    <p class="text-muted">Save your favorite items to your wishlist for later.</p>
                    <a href="{{ route('shop') }}" class="btn btn-lg btn-pink mt-3">
                        Add Products
                    </a>
                </div>
            </div>
        @endif
    </main>
    {{-- @push('scripts')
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
            </script>
            @endpush --}}
</x-layout>
