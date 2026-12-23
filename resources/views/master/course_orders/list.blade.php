@extends('master.layout.layout')
@section('main_content')
    <h6 class="mb-0 text-uppercase">Course Orders</h6>
    <hr />
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Order No</th>
                            <th>Customer / Participant</th>
                            <th>Contact</th>
                            <th>Courses</th>
                            <th>Total Amount</th>
                            <th>Payment Status</th>
                            <th>Razorpay Payment ID</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $order->order_number }}</strong></td>
                                <td>
                                    {{ $order->customer_name }}
                                    @if ($order->participant)
                                        <br><small class="text-muted">Participant #{{ $order->participant->id }}</small>
                                    @endif
                                </td>
                                <td>
                                    {{ $order->customer_phone }}
                                    @if ($order->customer_email)
                                        <br><small class="text-muted">{{ $order->customer_email }}</small>
                                    @endif
                                    @if ($order->customer_city)
                                        <br><small class="text-muted">{{ $order->customer_city }}</small>
                                    @endif
                                </td>
                                <td>
                                    @foreach ($order->items as $item)
                                        <div>
                                            {{ $item->course_name }}
                                            <small class="text-muted">(x{{ $item->quantity }} — ₹{{ number_format($item->subtotal, 2) }})</small>
                                        </div>
                                    @endforeach
                                </td>
                                <td><strong>₹{{ number_format($order->total_amount, 2) }}</strong></td>
                                <td>
                                    @if ($order->payment_status === 'paid')
                                        <span class="badge bg-success">Paid</span>
                                    @elseif ($order->payment_status === 'failed')
                                        <span class="badge bg-danger">Failed</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>
                                <td>{{ $order->razorpay_payment_id ?? '-' }}</td>
                                <td>{{ ($order->paid_at ?? $order->created_at)?->format('d-m-Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
