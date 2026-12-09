<!-- filepath: c:\my_first\resources\views\posts\components\product-card.blade.php -->
<style>
    .badges {
        margin-top: 5px;
    }

    .badge {
        display: inline-block;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 600;
        border-radius: 12px;
        margin-right: 5px;
    }

    .badge-category {
        background-color: #b19361;
        color: #fff;
    }

    .badge-species {
        background-color: #81ca33;
        color: #fff;
    }
    .card-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
        gap: 20px;
    }

    .product-default-single-item {
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        padding: 15px;
        border: 1px solid #eee ;
        border-radius: 10px;
        background: #fff;
    }

    .image-box {
        height: 250px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .image-box img {
        max-height: 100%;
        width: auto;
        object-fit: cover;
    }

    .title a {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>
<div class="product-default-single-item product-color--pink">
    <div class="image-box">
        <a href="{{ route('product.details', $product->id) }}" class="image-link">
            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
        </a>
        <div class="action-link">
            <div class="action-link-left">
                <a href="#" onclick="addToCart({{ $product->id }})">Add to Cart</a>
            </div>
            <div class="action-link-right">
                <a href="#" onclick="addToWishlist({{ $product->id }})" class="icon-heart"></a>
                <a href="{{ route('product.details', $product->id) }}"><i class="icon-eye"></i></a>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="content-left">
            <h6 class="title">
                <a href="{{ route('product.details', $product->id) }}">{{ $product->name }}</a>
            </h6>
            <div class="badges">
                <span class="badge bg-dark badge-category">{{ $product->category->name }}</span>
                <span class="badge bg-info badge-species">{{ $product->species->name }}</span>
            </div>
        </div>
        <div class="content-right">
            <span class="price">${{ $product->price }}</span>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        // Add to Cart Function
        function addToCart(productId) {
            $.ajax({
                url: "{{ route('cart.store') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    product_id: productId,
                    quantity: 1
                },
                success: function(response) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success',
                        text: response.message,
                        confirmButtonColor: '#BBAABB',
                    });
                    updateCounts();
                },
                error: function(xhr) {
                    let errorMessage = 'Failed to add product to cart.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage,
                        confirmButtonColor: '#BBAABB',
                    });
                }
            });
        }

        // Add to Wishlist Function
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
                        confirmButtonColor: '#BBAABB',
                    });
                    updateCounts();
                },
                error: function(xhr) {
                    let errorMessage = 'Failed to add product to wishlist.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMessage = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage,
                        confirmButtonColor: '#BBAABB',
                    });
                }
            });
        }
    </script>
@endpush
