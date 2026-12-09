{{-- filepath: resources/views/orders/show.blade.php --}}
<x-layout>
    <main class="py-3 px-5 mx-auto" style="max-width: 900px;">
        <x-breadcrumb :breadcrumbs="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Orders History', 'url' => route('ordershistory')],
            ['label' => 'Invoice', 'url' => '#'],
        ]" />
        <div class="card shadow-sm border-0">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <div>
                    <h4 class="mb-1 text-white">Invoice #{{ $order->id }}</h4>
                    <small>Order Date: {{ $order->created_at->format('d M Y, h:i A') }}</small>
                </div>
                <div class="text-end">
                    <span class="badge bg-warning">{{ $order->status }}</span>
                </div>
            </div>

            <div class="card-body">
                {{-- Shipping Address --}}
                <div class="mb-4">
                    <h5 class="mb-3">Shipping Address</h5>
                    <div class="bg-light p-3 rounded">
                        <p class="mb-1 fw-bold">{{ $order->shippingAddress->name }}</p>
                        <p class="mb-1">{{ $order->shippingAddress->street }}, {{ $order->shippingAddress->city }}</p>
                        @if ($order->shippingAddress->apartment)
                            <p class="mb-1">Apartment: {{ $order->shippingAddress->apartment }}</p>
                        @endif
                        @if ($order->shippingAddress->additional_info)
                            <p class="mb-0">Note: {{ $order->shippingAddress->additional_info }}</p>
                        @endif
                    </div>
                </div>

                {{-- Order Items Table --}}
                <h5 class="mb-3">Order Items</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Product</th>
                                <th scope="col" class="text-center">Quantity</th>
                                <th scope="col" class="text-end">Unit Price</th>
                                <th scope="col" class="text-end">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($order->orderItems as $item)
                                <tr>
                                    <td>{{ $item->product->name }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">${{ number_format($item->unit_price, 2) }}</td>
                                    <td class="text-end">${{ number_format($item->quantity * $item->unit_price, 2) }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Totals --}}
                <div class="d-flex justify-content-end mt-4">
                    <div style="width: 300px;">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-medium">Subtotal:</span>
                            <span>${{ number_format($order->orderItems->sum(fn($item) => $item->quantity * $item->unit_price), 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-medium">Tax (10%)</span>
                            <span>${{ number_format($order->orderItems->sum(fn($item) => $item->quantity * $item->unit_price) * 0.1, 2) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between fs-5 fw-bold">
                            <span>Total:</span>
                            <span>${{ number_format($order->total_price, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</x-layout>
