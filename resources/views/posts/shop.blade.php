<!-- filepath: c:\my_first\resources\views\posts\shop.blade.php -->
<x-layout>
    <main class="py-3 px-5 mx-auto max-w-screen-lg">

        <x-breadcrumb :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Shop', 'url' => route('shop')]]" />

        <!-- Shop Section -->
        <div class="shop-section">
            <div class="container">
                <div class="row flex-column-reverse flex-lg-row">
                    <div class="col-lg-3">
                        <!-- Sidebar Area -->
                        <div class="siderbar-section">
                            <div class="sidebar-single-widget">
                                <h6 class="sidebar-title">Search</h6>
                                <input type="text" id="search-bar" class="form-control" value="{{ request('search') }}"
                                    placeholder="Search products..." onkeyup="applyFilters()">
                            </div>

                            <div class="sidebar-single-widget">
                                <h6 class="sidebar-title">Filter by Categories</h6>
                                <div class="filter-type-select">
                                    <ul>
                                        @foreach ($categories as $category)
                                            <li>
                                                <label class="checkbox-default">
                                                    <input type="checkbox" name="category" value="{{ $category->id }}"
                                                        onchange="applyFilters()"
                                                        {{ in_array($category->id, explode(',', request('categories', ''))) ? 'checked' : '' }}>
                                                    <span>{{ $category->name }}</span>
                                                </label>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>

                            <div class="sidebar-single-widget">
                                <h6 class="sidebar-title">Filter by Species</h6>
                                <div class="filter-type-select">
                                    <ul>
                                        @foreach ($species as $specie)
                                            <li>
                                                <label class="checkbox-default">
                                                    <input type="checkbox" name="species" value="{{ $specie->id }}"
                                                        onchange="applyFilters()"
                                                        {{ in_array($specie->id, explode(',', request('species', ''))) ? 'checked' : '' }}>
                                                    <span>{{ $specie->name }}</span>
                                                </label>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-9">
                        <!-- Product Grid -->
                        <div id="product-grid">
                            @include('posts.components.product-grid', ['products' => $products])
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                function applyFilters(page = 1) {
                    const selectedCategories = Array.from(document.querySelectorAll('input[name="category"]:checked')).map(cb => cb
                        .value);
                    const selectedSpecies = Array.from(document.querySelectorAll('input[name="species"]:checked')).map(cb => cb
                        .value);
                    const searchQuery = document.getElementById('search-bar').value;

                    $.ajax({
                        url: "{{ route('shop') }}",
                        method: "GET",
                        data: {
                            categories: selectedCategories.join(','),
                            species: selectedSpecies.join(','),
                            search: searchQuery,
                            page: page
                        },
                        success: function(response) {
                            $('#product-grid').html(response);
                        },
                        error: function() {
                            alert('An error occurred while fetching the products.');
                        }
                    });
                }
            </script>

            <script>
                // Intercept pagination link clicks
                $(document).on('click', '.pagination a.page-link', function(e) {
                    e.preventDefault();
                    const page = $(this).attr('href').split('page=')[1];
                    applyFilters(page);
                });
            </script>
        @endpush

    </main>
</x-layout>
