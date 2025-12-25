@extends('admin.layout.master')

@section('title', 'Trang chủ')

@section('body')
        <!-- cards -->
        <div class="cardBox">
            <div class="card">
                <div>
                    <div class="numbers">{{$count['product']}}</div>
                    <div class="cardName">Sản phẩm</div>
                </div>
                <div class="iconBx">
                    <ion-icon name="file-tray-stacked-outline"></ion-icon>
                </div>
            </div>
            <div class="card">
                <div>
                    <div class="numbers">{{$count['customer']}}</div>
                    <div class="cardName">Khách hàng</div>
                </div>
                <div class="iconBx">
                    <ion-icon name="person-circle-outline"></ion-icon>
                </div>
            </div>
            <div class="card">
                <div>
                    <div class="numbers">{{$count['order']}}</div>
                    <div class="cardName">Đơn hàng</div>
                </div>
                <div class="iconBx">
                    <ion-icon name="document-text-outline"></ion-icon>   
                </div>
            </div>
            <div class="card">
                <div>
                    <div class="numbers">{{formatPrice($earn, 0)}}</div>
                    <div class="cardName">Thu nhập</div>
                </div>
                <div class="iconBx">
                    <ion-icon name="cash-outline"></ion-icon>
                </div>
            </div>
        </div>
        
        <div class="details">
            <!-- oder details list -->
            <div class="recentOrders">
                <div class="cardHeader">
                    <h2>Đơn hàng gần đây</h2>
                    <a href="admin/order" class="btn">Xem tất cả</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <td>ID</td>
                            <td>Tên</td>
                            <td>Giá</td>
                            <td>Thanh toán</td>
                            <td>Trạng thái</td>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($orders as $order)
                        <tr>
                            <td>#{{$order->id}}</td>
                            <td>{{$order->user_fullname}}</td>
                            <td>{{formatPrice($order->total_price, 0)}}</td>
                            <td class="text-uppercase">{{$order->payment}}</td>
                            @if($order->status == 0)
                            <td><span class="status pending">Chờ xử lý</span></td>
                            @elseif($order->status == 1)
                            <td><span class="status inprogress">Đang xử lý</span></td>
                            @elseif($order->status == 2)
                            <td><span class="status delivered">Đã giao</span></td>
                            @elseif($order->status == 3)
                            <td><span class="status return">Trả hàng</span></td>
                            @else
                            <td><span class="status cancel">Hủy</span></td>
                            @endif
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- New Customers -->
            <div class="recentCustomers">
                <div class="cardHeader">
                    <h2>Khách hàng gần đây</h2>
                </div>
                <table>
                    @foreach($customers as $customer)
                    <tr>
                        <td width="60px">
                            <div class="imgBx">
                                <img src=" {{ $customer->avatar ?? 'storage/uploads/user/no_avatar.png'}}" >
                            </div>
                        </td>
                        <td>
                            <a href="admin/customer/{{$customer->id}}">
                                <h4>{{$customer->fullname}}</h4>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </table>
            </div>
        </div>
@endsection
