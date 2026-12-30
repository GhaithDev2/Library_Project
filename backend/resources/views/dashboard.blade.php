@extends('layouts.app')

@section('content')
<h3 class="mb-4 fw-bold" style="color: #285B4D;">
    Dashboard
</h3>

{{-- General Statistics --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3" style="background: #F6F3EB;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Books</p>
                    <h3 class="fw-bold mb-0">{{ $booksCount }}</h3>
                </div>
                <i class="bi bi-book fs-1" style="color: #285B4D;"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3" style="background: #F6F3EB;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Categories</p>
                    <h3 class="fw-bold mb-0">{{ $categoriesCount }}</h3>
                </div>
                <i class="bi bi-tags fs-1" style="color: #285B4D;"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card border-0 shadow-sm p-3" style="background: #F6F3EB;">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Total Orders</p>
                    <h3 class="fw-bold mb-0">{{ $ordersCount }}</h3>
                </div>
                <i class="bi bi-cart3 fs-1" style="color: #285B4D;"></i>
            </div>
        </div>
    </div>

</div>


{{-- Orders Statistics --}}
<h5 class="fw-bold mb-3" style="color: #285B4D;">
    Orders Overview
</h5>

<div class="row g-3 mb-4">

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3">
            <p class="text-muted mb-1">Preparing</p>
            <h3 class="fw-bold mb-0">{{ $preparingOrders }}</h3>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3">
            <p class="text-muted mb-1">Sent</p>
            <h3 class="fw-bold mb-0">{{ $sentOrders }}</h3>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3">
            <p class="text-muted mb-1">Received</p>
            <h3 class="fw-bold mb-0">{{ $receivedOrders }}</h3>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3">
            <p class="text-muted mb-1">Unpaid Orders</p>
            <h3 class="fw-bold mb-0">{{ $unpaidOrders }}</h3>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3">
            <p class="text-muted mb-1">Rejected</p>
            <h3 class="fw-bold mb-0">{{ $rejectedOrders }}</h3>
        </div>
    </div>

    <div class="col-md-3 col-sm-6">
        <div class="card border-0 shadow-sm p-3">
            <p class="text-muted mb-1">Cancelled</p>
            <h3 class="fw-bold mb-0">{{ $cancelledOrders }}</h3>
        </div>
    </div>

</div>


{{-- Latest Orders --}}
<div class="card border-0 shadow-sm">

    <div class="card-header bg-white py-3">
        <h5 class="fw-bold mb-0" style="color: #285B4D;">
            Latest Orders
        </h5>
    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-hover align-middle mb-0">

                <thead style="background: #F6F3EB;">
                    <tr>
                        <th class="ps-3">Order ID</th>
                        <th>Borrower</th>
                        <th>Status</th>
                        <th>Payment</th>
                        <th>Date</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($latestOrders as $order)

                        <tr>
                            <td class="ps-3">#{{ $order->id }}</td>

                            <td>
                                {{ $order->user->name ?? 'Unknown' }}
                            </td>

                            <td>
                                @if($order->status == 'preparing')
                                    <span class="badge bg-warning text-dark">Preparing</span>
                                @elseif($order->status == 'sent')
                                    <span class="badge bg-primary">Sent</span>
                                @elseif($order->status == 'received')
                                    <span class="badge bg-success">Received</span>
                                @elseif($order->status == 'rejected')
                                    <span class="badge bg-danger">Rejected</span>
                                @elseif($order->status == 'cancelled')
                                    <span class="badge bg-secondary">Cancelled</span>
                                @endif
                            </td>

                            <td>
                                @if($order->payment_status == 'paid')
                                    <span class="badge bg-success">Paid</span>
                                @else
                                    <span class="badge bg-danger">Unpaid</span>
                                @endif
                            </td>

                            <td>
                                {{ $order->created_at->format('Y-m-d') }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                No orders found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>
@endsection
