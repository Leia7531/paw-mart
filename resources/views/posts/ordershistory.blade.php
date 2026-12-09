{{-- filepath: c:\my_first\resources\views\posts\ordershistory.blade.php --}}
<x-layout>
    <main class="py-3 px-5 mx-auto max-w-screen-lg">
        <x-breadcrumb :breadcrumbs="[
            ['label' => 'Home', 'url' => route('home')],
            ['label' => 'Orders History', 'url' => route('ordershistory')],
        ]" />

        @if ($orders->isEmpty())
            <div class="alert alert-info">You have no orders yet.</div>
        @else
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Total Price</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
                                <td>${{ number_format($order->total_price, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $order->status === 'pending' ? 'warning' : 'success' }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('orders.show', $order->id) }}" class="btn btn-pink btn-sm">
                                        View Invoice
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </main>
</x-layout>
