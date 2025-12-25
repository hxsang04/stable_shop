@extends('admin.layout.master')

@section('title', 'Chi tiết đơn hàng')

@section('body')

    <div class="details details2">
        <div class="recentOrders">
            <div class="cardHeader">
                <h2>Chi tiết đơn hàng #{{$order->id}}</h2>
            </div>
            <table class="tableCustomerDetails">
                <tbody>
                    <tr>
                        <td>ID</td>
                        <td style="width: 70%">#{{$order->id}}</td>
                    </tr>
                    <tr>
                        <td>Họ tên</td>
                        <td>{{$order->user_fullname}}</td>
                    </tr>
                    <tr>
                        <td>Số điện thoại</td>
                        <td>{{$order->user_phonenumber}}</td>
                    </tr>
                    <tr>
                        <td>Địa chỉ</td>
                        <td>{{$order->user_address}}, {{$order->user_country}}</td>
                    </tr>
                    <tr>
                        <td>Ngày đặt</td>
                        <td>{{$order->created_at}}</td>
                    </tr>
                    <tr>
                        <td>Trạng thái đơn hàng</td>
                        
                        @if($order->status == 0)
                        <td>Chờ xử lý</td>
                        @elseif($order->status == 1)
                        <td>Đang xử lý</td>
                        @elseif($order->status == 2)
                        <td>Đã giao</td>
                        @else
                        <td>Trả hàng</td>
                        @endif
                        
                    </tr>
                    <tr>
                        <td>Phương thức thanh toán</td>
                        <td class="text-uppercase">{{$order->payment}}</td>
                    </tr>
                </tbody>
            </table>
            <table>
                <thead>
                    <tr>
                        <td class="text-start">Tên sản phẩm </td>
                        <td>Màu sắc</td>
                        <td>Kích thước</td>
                        <td>Đơn giá</td>
                        <td>Số lượng</td>
                        <td>Giảm giá</td>
                        <td>Tạm tính</td>
                    </tr>
                </thead>
                <tbody>
                    
                    @foreach ($order->orderDetails as $orderDetail)
                    <tr>
                        <td class="d-flex align-items-center">
                            <img class="imgProduct" src="{{$orderDetail->productDetail->colorImg_1}}">
                            <strong>{{$orderDetail->productDetail->product->productname}}</strong>
                        </td>
                        <td>{{$orderDetail->productDetail->color}}</td>
                        <td>{{$orderDetail->productDetail->size}}</td>
                        <td>{{formatPrice($orderDetail->productDetail->product->price_sale, 0)}}</td>
                        <td>{{$orderDetail->quantity}}</td>
                        <td>{{$order->discount}}%</td>
                        <td>
                            <strong>{{formatPrice($orderDetail->amount, 0)}}</strong>
                        </td>
                    </tr>
                     @endforeach

                </tbody>
            </table>
            <div class="totalPrice d-flex justify-content-between">
                <strong>Tổng cộng:</strong>
                <strong>{{formatPrice($order->total_price, 0)}}</strong>
            </div>
        </div>
    </div>

@endsection