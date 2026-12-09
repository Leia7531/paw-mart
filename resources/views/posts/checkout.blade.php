{{-- filepath: c:\my_first\resources\views\posts\checkout.blade.php --}}
<x-layout>
    {{-- Display Validation Errors --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <main class="py-3 px-5 mx-auto max-w-screen-lg">
        <x-breadcrumb :breadcrumbs="[['label' => 'Home', 'url' => route('home')], ['label' => 'Checkout', 'url' => route('checkout')]]" />

        <div class="checkout-section">
            <div class="row">
                {{-- Shipping Address Selection --}}
                <div class="col-lg-6">
                    <div class="card shadow-sm mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Shipping Address</h5>

                            <form id="shipping-form" action="{{ route('checkout.placeOrder') }}" method="POST">
                                @csrf

                                {{-- Existing Addresses --}}
                                @if ($addresses->isNotEmpty())
                                    <div class="mb-3">
                                        <label for="existing-address" class="form-label">Select an Address</label>
                                        <select name="shipping_address_id" id="existing-address" class="form-control"
                                            {{ old('use_new_address') ? 'disabled' : '' }}>
                                            @foreach ($addresses as $address)
                                                <option value="{{ $address->id }}"
                                                    {{ $address->is_default ? 'selected' : '' }}>
                                                    {{ $address->name }}, {{ $address->street }}, {{ $address->city }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" id="use-new-address"
                                            name="use_new_address" {{ old('use_new_address') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="use-new-address">
                                            Use a new shipping address
                                        </label>
                                    </div>
                                @else
                                    <p class="text-muted">You don't have any saved shipping addresses. Please add a new
                                        one below.</p>
                                    <input type="checkbox" hidden name="use_new_address" checked>
                                @endif

                                {{-- New Address Form --}}
                                <div id="new-address-form"
                                    class="{{ $addresses->isEmpty() || old('use_new_address') ? '' : 'd-none' }}">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Full Name</label>
                                        <input type="text" name="name" id="name" class="form-control"
                                            value="{{ old('name') }}">
                                        @error('name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="city" class="form-label">City</label>
                                        <input type="text" name="city" id="city" class="form-control"
                                            value="{{ old('city') }}">
                                        @error('city')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="street" class="form-label">Street</label>
                                        <input type="text" name="street" id="street" class="form-control"
                                            value="{{ old('street') }}">
                                        @error('street')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="apartment" class="form-label">Apartment</label>
                                        <input type="text" name="apartment" id="apartment" class="form-control"
                                            value="{{ old('apartment') }}">
                                        @error('apartment')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <div class="mb-3">
                                        <label for="additional_info" class="form-label">Additional Info</label>
                                        <textarea name="additional_info" id="additional_info" class="form-control" rows="3">{{ old('additional_info') }}</textarea>
                                        @error('additional_info')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-pink btn-block">Place Order</button>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Order Summary --}}
                <div class="col-lg-6">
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
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const useNewAddressCheckbox = document.getElementById('use-new-address');
                const newAddressForm = document.getElementById('new-address-form');
                const existingAddressSelect = document.getElementById('existing-address');

                if (useNewAddressCheckbox) {
                    useNewAddressCheckbox.addEventListener('change', function() {
                        if (this.checked) {
                            newAddressForm.classList.remove('d-none');
                            existingAddressSelect.disabled = true;
                        } else {
                            newAddressForm.classList.add('d-none');
                            existingAddressSelect.disabled = false;
                        }
                    });
                }
            });
        </script>
    @endpush
</x-layout>
