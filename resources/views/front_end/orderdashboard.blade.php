@extends('front_end.template.layout')
@section('content')

<main>
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
      <h2 class="page-title">{{ __('auth.orders') }}</h2>
      <div class="row">
        <div class="col-lg-3">
          <ul class="account-nav">
            <li><a href="{{route('userdashboard')}}" class="menu-link menu-link_us-s">{{ __('auth.dashboard') }}</a></li>
            <li><a href="{{route('myorders')}}" class="menu-link menu-link_us-s menu-link_active">{{ __('auth.orders') }}</a></li>
            <li><a href="{{route('myaddresses')}}" class="menu-link menu-link_us-s">{{ __('auth.addresses') }}</a></li>
            <li><a href="{{route('editprofile')}}" class="menu-link menu-link_us-s">{{ __('auth.account_details') }}</a></li>
            <li><a href="{{route('mywishlist')}}" class="menu-link menu-link_us-s">{{ __('auth.wishlist') }}</a></li>
            <li><a href="javascript:void(0)" onclick="showAlertModal('{{ __('auth.logout') }}', '{{ __('auth.logout_confirm') }}', '{{ route('logoutuser') }}')" class="menu-link menu-link_us-s">{{ __('auth.logout') }}</a></li>
          </ul>
        </div>
        <div class="col-lg-9">
          <div class="page-content my-account__orders-list">
          @if($orders->isNotEmpty())
            <table class="orders-table">
              <thead>
                <tr>
                <th>{{ __('auth.no') }}</th>
                  <th>{{ __('auth.order_id') }}</th>
                  <th>{{ __('auth.date') }}</th>
                  <th>{{ __('auth.status') }}</th>
                  <th>{{ __('auth.total') }}</th>
                  <th>{{ __('auth.actions') }}</th>
                </tr>
              </thead>
              <tbody>
              @foreach($orders as $order)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <!-- <td>
                                                        @foreach($order->products as $product)
                                                            <div class="product-name" title="{{ $product->product_name }}">
                                                                {{ $product->product_name }}
                                                            </div>
                                                        @endforeach
                                                    </td> -->
                                                    <td><?php echo config('global.sale_order_prefix').date(date('Ymd', strtotime($order->created_at))).$order->order_id; ?></td>
                                                    <td>{{ \Carbon\Carbon::parse($order->created_at)->format('d M Y') }}</td>
                                                    <td >{{ order_status($order->status) }}</td>
                                                    <td>AED {{$order->grand_total}} for {{ $order->products->sum('quantity') }} items</td>
                                                    <td><a href="{{ route('order.details', $order->order_id) }}" class="btn btn-primary">VIEW</a></td>
                                                </tr>
                                            @endforeach
              </tbody>
            </table>
            @else
                <!-- Empty Orders Message -->
                <div class="text-center mt-4">
                    <img src="{{ asset('front_end/assets/emptys/no-orders.png') }}" alt="No Orders" width="200">
                    <h4 class="mt-3">{{ __('auth.no_orders_found') }}</h4>
                    <p>{{ __('auth.no_orders_text') }}</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">{{ __('auth.shop_now') }}</a>
                </div>
            @endif
          </div>
        </div>
      </div>
    </section>
  </main>

  <div class="mb-5 pb-xl-5"></div>
  
@endsection 