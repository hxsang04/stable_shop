@extends('customer.layout.account')

@section('account_body')
    <h3 class="account-content-title mb-20">Lịch sử đơn hàng</h3>
    <div class="account-table-area">
        <table class="account-table">
            <thead>
                <tr>
                    <th>Mã đơn hàng</th>
                    <th>Ngày / Giờ</th>
                    <th>Thanh toán</th>
                    <th>Trạng thái</th>
                    <th>Tổng tiền</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($orders as $order)
                <tr id="ord-{{$order->id}}">
                    <td>#{{$order->id}}</td>
                    <td>{{date_format($order->created_at, 'M d, Y')}}</td>
                    <td>{{$order->payment == 'cod' && $order->status != 2 ? 'Chưa thanh toán' : 'Đã thanh toán'}}</td>

                    @if($order->status == 0)
                    <td><span class="status pending">Chờ xử lý</span></td>
                    @elseif($order->status == 1)
                    <td><span class="status inprogress">Đang xử lý</span></td>
                    @elseif($order->status == 2)
                    <td><span class="status delivered">Đã giao</span></td>
                    @elseif($order->status == 3)
                    <td><span class="status return">Trả hàng</span></td>
                    @else
                    <td><span class="status cancel">Đã hủy</span></td>
                    @endif

                    <td>{{formatPrice($order->total_price, 0)}}</td>
                    <td>
                        @if($order->status == 0)
                        <button class="btn btn-secondary cancel" onclick="updateStatus({{$order->id}},4)">Hủy</button>
                        @elseif($order->status == 1)
                        <button class="btn btn-secondary return" onclick="updateStatus({{$order->id}},3)">Trả hàng</button>
                        <button class="btn btn-danger received" onclick="updateStatus({{$order->id}},2)">Đã nhận</button>
                        @endif
                        <a href="/my-account/order/{{$order->id}}" class="btn btn-primary detail">Chi tiết</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    {{ $orders->links() }}
@endsection