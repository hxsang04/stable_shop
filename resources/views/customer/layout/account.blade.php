@extends('customer.layout.master')

@section('title','Tài khoản của tôi')

@section('body')

    <section class="my-account-section section-padding">
        <div class="my-container2">
            <p class="account-welcome-text mb-30">Xin chào, chào mừng bạn đến với hồ sơ của mình!</p>
            @if(session('success'))
        <div class="alert alert-success alert-block alert-dismissible fade show" role="alert">    
            <strong>{{session('success')}}</strong>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button>
        </div>
    @endif
            <div class="my-account-section-inner d-flex">
                <div class="account-left-sidebar">
                    <h2 class="account-content-title h3 mb-20">Hồ sơ của tôi</h2>
                    <ul class="account-menu nav flex-column">
                        <li class="account-menu-list">
                            <a href="/my-account/profile" class="{{(request()->segment(2) == 'profile') ? 'active' : ''}}">Bảng điều khiển</a>
                        </li>
                        <li class="account-menu-list">
                            <a href="/my-account/order" class="{{(request()->segment(2) == 'order') ? 'active' : ''}}">Đơn hàng</a>
                        </li>
                        <li class="account-menu-list">
                            <a href="/wishlist">Yêu thích</a>
                        </li>
                        <li class="account-menu-list">
                            <form action="logout" method="POST">
                                @csrf
                                <button type="submit">Đăng xuất</button>
                            </form>
                        </li>
                    </ul>
                </div>
                <!-- Tab panes -->
                <div class="account-wrapper tab-content">
                    @yield('account_body')
                </div>
            </div>
        </div>
    </section>
    @include('customer.component.shipping_banner')

@endsection
