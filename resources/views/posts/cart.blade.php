<!-- filepath: c:\my_first\resources\views\posts\cart.blade.php -->
<x-layout>
    <main class="py-3 px-5 mx-auto max-w-screen-lg">
        <x-breadcrumb :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Cart', 'url' => route('cart')]]" />

        @if ($cart && $cart->cartItems->isNotEmpty())
            <!-- Cart Section -->
            <div class="cart-section">
                <div class="row">
                    <!-- Cart Items Table -->
                    <div class="col-lg-8">
                        <div class="cart-table-wrapper">
                            <div class="table-responsive">
                                <table class="table table-hover align-middle">
                                    <thead class="bg-light">
                                        <tr>
                                            <th>Product</th>
                                            <th>Price</th>
                                            <th>Quantity</th>
                                            <th>Total</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($cart->cartItems as $item)
                                            <tr>
                                                <td class="align-middle">
                                                    <div class="d-flex align-items-center">
                                                        <img src="{{ asset('storage/' . $item->product->image) }}"
                                                            alt="{{ $item->product->name }}" class="img-thumbnail"
                                                            style="width: 60px; height: 60px;">
                                                        <span class="ms-3">{{ $item->product->name }}</span>
                                                    </div>
                                                </td>
                                                <td class="align-middle">${{ $item->unit_price }}</td>
                                                <td class="align-middle">
                                                    <form action="{{ route('cart.update', $item->id) }}" method="POST"
                                                        class="d-flex align-items-center">
                                                        @csrf
                                                        @method('PUT')
                                                        <input type="number" name="quantity"
                                                            value="{{ $item->quantity }}" min="1"
                                                            class="form-control form-control-sm w-50">
                                                        <button type="submit"
                                                            class="btn btn-sm btn-info ms-2">Update</button>
                                                    </form>
                                                </td>
                                                <td class="align-middle">${{ $item->quantity * $item->unit_price }}</td>
                                                <td class="align-middle">
                                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            class="btn btn-sm btn-pink">Remove</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Checkout Bill -->
                    <div class="col-lg-4">
                        <div class="card shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title">Order Summary</h5>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <span>Subtotal</span>
                                    <span>${{ $cart->cartItems->sum(fn($item) => $item->quantity * $item->unit_price) }}</span>
                                </div>
                                <div class="d-flex justify-content-between mt-2">
                                    <span>Tax (10%)</span>
                                    <span>${{ $cart->cartItems->sum(fn($item) => $item->quantity * $item->unit_price) * 0.1 }}</span>
                                </div>
                                <hr>
                                <div class="d-flex justify-content-between">
                                    <strong>Total</strong>
                                    <strong>${{ $cart->cartItems->sum(fn($item) => $item->quantity * $item->unit_price) * 1.1 }}</strong>
                                </div>
                                <a href="{{ route('checkout') }}" class="btn btn-pink btn-outline mt-4">Proceed to
                                    Checkout</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty Cart Section -->
            <div class="empty-cart-section section-fluid">
                <div class="emptycart-wrapper text-center">
                    <div class="image">
                        <img class="img-fluid" src="{{ asset('assets/images/emprt-cart/Empty cart .jpg') }}"
                            alt="Empty Cart">
                    </div>
                    <h6 class="sub-title">Sorry Mate... No item Found inside your cart!</h6>
                    <a href="{{ route('shop') }}" class="btn btn-lg btn-pink mt-3">Start Shopping</a>
                </div>
            </div>
        @endif
    </main>
</x-layout>
