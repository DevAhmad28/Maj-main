@extends('front_end.template.layout')
@section('content')
@php
use App\Models\ProductModel;
@endphp
<main>
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
      <h2 class="page-title">{{ __('auth.my_order') }}</h2>
      <div class="row">
        <div class="col-lg-3">
          <ul class="account-nav">
            <li><a href="{{route('userdashboard')}}" class="menu-link menu-link_us-s ">{{ __('auth.dashboard') }}</a></li>
            <li><a href="{{route('myorders')}}" class="menu-link menu-link_us-s menu-link_active">{{ __('auth.orders') }}</a></li>
            <li><a href="{{route('myaddresses')}}" class="menu-link menu-link_us-s">{{ __('auth.addresses') }}</a></li>
            <li><a href="{{route('editprofile')}}" class="menu-link menu-link_us-s">{{ __('auth.account_details') }}</a></li>
            <li><a href="{{route('mywishlist')}}" class="menu-link menu-link_us-s">{{ __('auth.wishlist') }}</a></li>
            <li><a href="javascript:void(0)" onclick="showAlertModal('{{ __('auth.logout') }}', '{{ __('auth.logout_confirm') }}', '{{ route('logoutuser') }}')" class="menu-link menu-link_us-s">{{ __('auth.logout') }}</a></li>
          </ul>
        </div>
        <div class="col-lg-9">
            <div class="page-content my-account__orders-list">
                <div class="order-complete mt-0">
                    <div class="order-info">
                        <div class="order-info__item">
                            <label>{{ __('auth.order_id') }}</label>
                            <span><?php echo config('global.sale_order_prefix').date(date('Ymd', strtotime($order->created_at))).$order->order_id; ?></span>
                        </div>
                        <div class="order-info__item">
                            <label>{{ __('auth.date') }}</label>
                            <span>{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y') }}</span>
                        </div>
                        <div class="order-info__item">
                            <label>{{ __('auth.total') }}</label>
                            <span>AED {{ number_format($order->grand_total, 2) }}</span>
                        </div>
                        <div class="order-info__item">
                            <label>{{ __('auth.payment_method') }}</label>
                            <span>{{ payment_mode($order->payment_mode) }}</span>
                        </div>
                    </div>

                    <div class="checkout__totals-wrapper">
                        <div class="checkout__totals">
                            <h3>{{ __('auth.order_details') }}</h3>
                            <table class="checkout-cart-items">
                                <thead>
                                    <tr>
                                        <th>{{ __('auth.product') }}</th>
                                        <th>{{ __('auth.subtotal') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $variations=[];
                                    ?>
                                    @foreach($order->products as $product)
                                   
                                    @if(!in_array($product->product_attribute_id,$variations))
                                    <tr>
                                        <td>
                                            {{ $product->product_name }}  @php
                                            $attributes = ProductModel::getSelectedProductAttributeValsFull($product->product_attribute_id)->first();
                                            @endphp
                                             @if( isset($attributes->attribute_name))
                                ( {{$attributes->attribute_values}})
                            @endif x {{ $product->quantity }}
                                           
                                        </td>
                                        <td class="text-end">
                                            AED {{ number_format($product->quantity * $product->sale_price, 2) }}
                                        </td>
                                    </tr>
                                    @endif
                                     <?php
                                     
                                    $variations[]=$product->product_attribute_id;
                                    ?>
                                    @endforeach
                                </tbody>
                            </table>

                            <table class="checkout-totals">
                                <tbody>
                                    <tr>
                                        <th>{{ __('auth.subtotal') }}</th>
                                        <td class="text-end">
                                         {{ __('auth.currency') }} {{ number_format(
                                            collect($order->products)
                                                ->unique('product_attribute_id') // ✅ Keep only unique product variations
                                                ->sum(function($product) {
                                                    return $product->quantity * $product->sale_price;
                                                }), 
                                            2) 
                                        }}
                                    </td>

                                    </tr>
                                    <tr>
                                        <th>{{ __('auth.shipping') }}</th>
                                        <td class="text-end">{{ $order->shipping_charge > 0 ? 'AED ' . number_format($order->shipping_charge, 2) : 'Free shipping' }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('auth.vat') }}</th>
                                        <td class="text-end">AED {{ number_format($order->vat, 2) }}</td>
                                    </tr>
                                    <tr>
                                        <th>{{ __('auth.total') }}</th>
                                        <td class="text-end">{{ __('auth.currency') }} {{ number_format($order->grand_total, 2) }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
      </div>
    </section>
  </main>

  <div class="mb-5 pb-xl-5"></div>
@endsection 