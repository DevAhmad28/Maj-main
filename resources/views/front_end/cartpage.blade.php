@extends('front_end.template.layout')
@section('content')
     <!--Body Container-->
     <main>
        <div class="mb-4 pb-4"></div>
        <section class="shop-checkout container">
          <h2 class="page-title">{{ __('messages.cart') }}</h2>
          <div class="checkout-steps">
            <a href="{{ route('cart') }}" class="checkout-steps__item active">
              <span class="checkout-steps__item-number">01</span>
              <span class="checkout-steps__item-title">
                <span>{{ __('messages.shopping_bag') }}</span>
                <em>{{ __('messages.manage_items') }}</em>
              </span>
            </a>
            @if(Auth::check())
            <a href="{{ route('checkout') }}" class="checkout-steps__item">
              <span class="checkout-steps__item-number">02</span>
              <span class="checkout-steps__item-title">
                <span>{{ __('messages.shipping_checkout') }}</span>
                <em>{{ __('messages.checkout_items') }}</em>
              </span>
            </a>
            @else
            <a href="#" data-aside="customerForms" class="js-open-aside checkout-steps__item">
              <span class="checkout-steps__item-number">02</span>
              <span class="checkout-steps__item-title">
                <span>{{ __('messages.shipping_checkout') }}</span>
                <em>{{ __('messages.checkout_items') }}</em>
              </span>
            </a>
            @endif
            <a href="#" class="checkout-steps__item">
              <span class="checkout-steps__item-number">03</span>
              <span class="checkout-steps__item-title">
                <span>{{ __('messages.confirmation') }}</span>
                <em>{{ __('messages.review_order') }}r</em>
              </span>
            </a>
          </div>
          @if($cart->isEmpty())
          <div class="text-center" style="width: 100%; height: 100%; display: flex ; align-items: center; justify-content: center; flex-direction: column; padding: 40px 10px;"><img loading="lazy" src="{{ asset('') }}front_end/assets/images/empty-cart.png" class="img-fluid mb-2" width="120" alt=""> <strong>{{ __('messages.no_items') }}</strong></div>
        @else
          <div class="shopping-cart mb-2">
            <div class="cart-table__wrapper">
              <table class="cart-table">
                <thead>
                  <tr>
                    <th>{{ __('messages.product') }}</th>
                    <th></th>
                    <th>{{ __('messages.price') }}</th>
                    <th>{{ __('messages.quantity') }}</th>
                    <th>{{ __('messages.subtotal') }}</th>
                    <th></th>
                  </tr>
                </thead>
                <tbody>
                    @foreach($cart as $item)
                    @php
    // Default values
    $color = null;
    $size = null;

    // Check if attributes exist
    if (isset($item['attributes']) && is_array($item['attributes'])) {
        foreach ($item['attributes'] as $attr) {
            if ($attr['attribute_name'] === "Color") {
                $color = $attr['attribute_values']; // Extract color value
            }
            if ($attr['attribute_name'] === "Size") {
                $size = $attr['attribute_values']; // Extract size value
            }
        }
    }
@endphp
                  <tr>
                    <td>
                      <div class="shopping-cart__product-item">
                        <a href="{{ route('productdetails', ['id' =>$item['product_id']]) }}">
                          <img loading="lazy" src="{{ $item['image'] }}" alt="{{ $item['name'] }}" width="120" height="120" alt="">
                        </a>
                      </div>
                    </td>
                    <td>
                      <div class="shopping-cart__product-item__detail">
                        <h4><a href="{{ route('productdetails', ['id' =>$item['product_id']]) }}"> {{ $item['name'] }}</a></h4>
                        <ul class="shopping-cart__product-item__options">
                          @if( $item['variant_name'])
                                <li><strong>{{$item['variant_name']}}:</strong> {{$item['variant_value']}}</li>
                            @endif
                            
                         </ul>
                      </div>
                    </td>
                    <td>
                      <span class="shopping-cart">AED {{ number_format($item['price'], 2) }}</span>
                    </td>
                    <td>
                      <div class="qty-control position-relative">
                        <input type="number" name="updates[]" value="{{ $item['quantity'] }}"  min="1" class="qty-control__number text-center">
                        <div class="qtyBtn qty-control__reduce" href="javascript:void(0);" data-id="{{ $item['id'] }}">-</div>
                        <div class="qtyBtn qty-control__increase" href="javascript:void(0);" data-id="{{ $item['id'] }}">+</div>
                      </div><!-- .qty-control -->
                    </td>
                    <td>
                        <input type="hidden" class="cat_item_quantity_{{ $item['id'] }}" name="cat_item_quantity_{{ $item['id'] }}" value="{{ $item['quantity'] }}" min="1">
                        <input type="hidden" name="cat_item_{{ $item['id'] }}" class="cat_item_{{ $item['id'] }}" value="{{$item['price']}}">
                      <span class="shopping-cart__subtotal cart-subtotal_{{ $item['id'] }}">AED {{ number_format($item['price'] * $item['quantity'], 2) }} 
                      
                      </span>
                    </td>
                    <td>
                      <a href="#" class="js-cart-item-remove remove-cart" data-id="{{ $item['id'] }}">
                        <svg width="10" height="10" viewBox="0 0 10 10" fill="#767676" xmlns="http://www.w3.org/2000/svg">
                          <path d="M0.259435 8.85506L9.11449 0L10 0.885506L1.14494 9.74056L0.259435 8.85506Z"/>
                          <path d="M0.885506 0.0889838L9.74057 8.94404L8.85506 9.82955L0 0.97449L0.885506 0.0889838Z"/>
                        </svg>                  
                      </a>
                    </td>
                  </tr>
                  @endforeach

                </tbody>
              </table>
              {{-- <div class="cart-table-footer">
                <form action="#" class="position-relative bg-body">
                  <input class="form-control" type="text" name="coupon_code" placeholder="Coupon Code">
                  <input class="btn-link fw-medium position-absolute top-0 end-0 h-100 px-4" type="submit" value="APPLY COUPON">
                </form>
                <button class="btn btn-light">UPDATE CART</button>
              </div> --}}
            </div>
            <div class="shopping-cart__totals-wrapper">
              <div class="sticky-content">
                <div class="shopping-cart__totals">
                  <h3>{{ __('messages.cart_totals') }}</h3>
                  <table class="cart-totals">
                    <tbody>
                      <tr>
                        <th>{{ __('messages.subtotal') }}</th>
                        
                        <td class="cart-subtotal text-end">AED {{ number_format($subtotal, 2) }}</td>
                        
                      </tr>
                      <tr>
                        <th>{{ __('messages.shipping') }}</th>
                          <td class="text-end">
                            {{-- <div class="form-check">
                                <input class="form-check-input form-check-input_fill" disabled type="checkbox" value="" id="free_shipping" 
                                    {{ empty($shipping) ? 'checked' : '' }}>
                                <label class="form-check-label" for="free_shipping">Free shipping</label>
                            </div> --}}
                            
                              
                                <label class="form-check-label" for="flat_rate"> AED {{ number_format($shipping, 2) }}</label>
                        
                            {{-- <div>
                                <a href="#" class="menu-link menu-link_us-s">CHANGE ADDRESS</a>
                            </div> --}}
                        </td>
                          {{-- <div class="form-check">
                            <input class="form-check-input form-check-input_fill" type="checkbox" value="" id="free_shipping">
                            <label class="form-check-label" for="free_shipping">Free shipping</label>
                          </div>
                          <div class="form-check">
                            <input class="form-check-input form-check-input_fill" type="checkbox" value="" id="flat_rate">
                            <label class="form-check-label" for="flat_rate">Flat rate: AED {{ number_format($shipping, 2) }}</label>
                          </div>
                          <div class="form-check">
                            <input class="form-check-input form-check-input_fill" type="checkbox" value="" id="local_pickup">
                            <label class="form-check-label" for="local_pickup">Local pickup: AED {{ number_format($shipping, 2) }}</label>
                          </div>
                          <div>Shipping to AL.</div>
                          <div>
                            <a href="#" class="menu-link menu-link_us-s">CHANGE ADDRESS</a>
                          </div> --}}
                       
                      </tr>
                      <tr>
                        <th>{{ __('messages.vat') }}</th>
                        <td class="text-end">AED {{ number_format($totalTax, 2) }}</td>
                      </tr>
                      <tr>
                        <th>{{ __('messages.total') }}</th>
                        <td class="text-end" id="cart-tgrandtotal">AED {{ number_format($grand_total, 2) }}</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <div class="mobile_fixed-btn_wrapper">
                  <div class="button-wrapper container">
                    @if(Auth::check())
                    <a href="{{ route('checkout') }}">
                        <button class="btn btn-primary btn-checkout">{{ __('messages.proceed_to_checkout') }}</button>
                    </a>
                @else
                    <button class="btn btn-primary btn-checkout js-open-aside" data-aside="customerForms">{{ __('messages.proceed_to_checkout') }}</button>
                @endif                  </div>
                </div>
              </div>
            </div>
          </div>
          @endif
        </section>
      </main>
  
            <!--End Body Container-->
@endsection 