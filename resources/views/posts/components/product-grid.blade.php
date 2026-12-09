<!-- filepath: c:\my_first\resources\views\posts\components\product-grid.blade.php -->
<div class="sort-product-tab-wrapper">
    <div class="container">
        <div class=" card-grid">
            @forelse ($products as $product)
                <div class=" product-default-single-item">
                    @include('posts.components.product-card', ['product' => $product])
                </div>
            @empty
                <p>No products found.</p>
            @endforelse
        </div>
    </div>

    <div class="page-pagination text-center">
        {{ $products->appends(request()->except('page'))->links() }}
    </div>
</div>
