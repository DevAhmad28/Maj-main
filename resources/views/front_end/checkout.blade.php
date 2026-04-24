@extends('front_end.template.layout')

@section('content')
<style>
    .checkout-cart-items,
.checkout-totals {
width: 100%;
border-collapse: collapse;
text-align: left; /* Align text properly */
}

.checkout-cart-items th,
.checkout-cart-items td,
.checkout-totals th,
.checkout-totals td {
padding: 10px;
border-bottom: 1px solid #ddd; /* Adds separation between rows */
}

.checkout-cart-items th,
.checkout-totals th {
text-align: left;
font-weight: bold;
}

.checkout-cart-items td:nth-child(2), 
.checkout-totals td {
text-align: right; /* Align price columns to the right */
}

    </style>
 <!--Body Container-->
 <main>
    <div class="mb-4 pb-4"></div>
    <section class="shop-checkout container">
      <h2 class="page-title">{{ __('messages.shipping_checkout') }}</h2>
      <div class="checkout-steps">
        <a href="{{ route('cart') }}" class="checkout-steps__item active">
          <span class="checkout-steps__item-number">01</span>
          <span class="checkout-steps__item-title">
            <span>{{ __('messages.shopping_bag') }}</span>
            <em>{{ __('messages.manage_items') }}</em>
          </span>
        </a>
        <a href="{{ route('checkout') }}" class="checkout-steps__item active">
          <span class="checkout-steps__item-number">02</span>
          <span class="checkout-steps__item-title">
            <span>{{ __('messages.shipping_checkout') }}</span>
            <em>{{ __('messages.manage_items') }}</em>
          </span>
        </a>
        <a href="#" class="checkout-steps__item">
          <span class="checkout-steps__item-number">03</span>
          <span class="checkout-steps__item-title">
            <span>{{ __('messages.confirmation') }}</span>
            <em>{{ __('messages.review_submit') }}</em>
          </span>
        </a>
      </div>

      <form method="post" name="checkout-form" action="{{ route('placeorder') }}">
       @csrf
        <div class="checkout-form">
          <div class="billing-info__wrapper">
              @if(session('error')) 
    <script>
        document.addEventListener("DOMContentLoaded", function () {
             validateAndShowAlertModal("Oops!","{{ session('error') }}", "javascript:void(0);");
        });
    </script>
@endif
            
            <div class="d-flex justify-content-md-between flex-wrap">
             
            <h4>{{ __('messages.billing_details') }}</h4>
            <button type="button" data-bs-toggle="modal" data-bs-target="#shipping" class="btn btn-primary mb-3">{{ __('messages.add_new_address') }}</button>
          </div>
          
                

           
            

            
             
            @foreach($addresses as $address)
            <div class=" col-12 my-account__address-item mb-2">
             <div class="my-account__address-item__title">
               <h5>{{ __('messages.billing_address') }}</h5>
                  <div class="d-flex gap-2">
                   
                    <a href="javascript:void(0);" class="edit-address" data-id="{{ $address->id }}">{{ __('messages.edit') }}</a>
                  </div>
               
             </div>
             
             <div class="my-account__address-item__detail">
               <p>{{ $address->full_name }}</p>
               <p>{{ $address->address }}</p>
               

               <div class="d-flex justify-content-between align-items-end">
                 <div>
                   <p>{{ $address->email }}</p>
                   <p>{{ $address->dial_code }} {{ $address->phone }}</p>
                 </div>
                 <div class="form-check">
                   <input class="form-check-input form-check-input_fill" value="{{$address->id}}" {{($address->is_default==1)?'checked':''}} data-id="{{ $address->id }}"  name="billing_address_id" checked="" type="radio" value="" id="deag1">
                   <label class="form-check-label" for="deag1">{{ __('messages.select_address') }}</label>
                 </div>
               </div>
             </div>
         </div>
             @endforeach
            

            <div id="shipping-address-container"></div>

            <div class="col-md-12">
              <div class="mt-3">
                <textarea class="form-control form-control_gray" name="order_notes" placeholder="{{ __('messages.order_notes') }}" cols="30" rows="8"></textarea>
              </div>
            </div>
          </div>
          <div class="checkout__totals-wrapper">
            <div class="sticky-content">
              <div class="checkout__totals">
                <h3>{{ __('messages.your_order') }}</h3>
                <table class="checkout-cart-items">
                  <thead>
                    <tr>
                        <th>{{ __('messages.product') }}</th>
                        <th class="text-end">{{ __('messages.subtotal') }}</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($cart as $item)

                    <tr>
                      <td>
                       {{ $item['name'] }} * {{  $item['quantity']}} 
                        @if( $item['variant_name'])
                                ( {{$item['variant_value']}})
                            @endif
                      </td>
                      <td>
                      AED  {{ number_format($item['price'], 2) }}
                      </td>
                    </tr>
                    @endforeach
                 
                  </tbody>
                </table>
                <table class="checkout-totals">
                  <tbody>
                    <tr>
                      <th >{{ __('messages.subtotal') }}</th>
                      <td >AED {{ number_format($subtotal, 2) }}</td>
                    </tr>
                    <tr>
                      <th >{{ __('messages.shipping') }}</th>
                      <td>{{ $shipping ? 'AED ' . number_format($shipping, 2) : 'Free shipping' }}</td>
                    </tr>
                    <tr>
                      <th >{{ __('messages.vat') }}</th>
                      <td>AED {{ number_format($totalTax, 2) }}</td>
                    </tr>
                    <tr>
                      <th >{{ __('messages.total') }}</th>
                      <td>AED {{ number_format($grand_total, 2) }}</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <div class="checkout__payment-methods">
                <div class="form-check">
                  <input class="form-check-input form-check-input_fill" type="radio" value="2" name="checkout_payment_method" id="checkout_payment_method_1" checked>
                  <label class="form-check-label" for="checkout_payment_method_1">
                    {{ __('messages.debit_card') }}
                   
                  </label>
                </div>
                
                
                
                <div class="policy-text">
                 {{ __('messages.privacy_notice') }} <a href="{{route('privacy-policy')}}" target="_blank">{{ __('messages.privacy_policy') }}</a>.
                </div>
              </div>
              <a href="{{ route('placeorder') }}"><button class="btn btn-primary btn-checkout">{{ __('messages.place_order') }}</button></a>
            </div>
          </div>
        </div>
      </form>
    </section>
  </main>

  <div class="modal fade" id="shipping" tabindex="-1">
    <div class="modal-dialog quick-view modal-dialog-centered">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="p-4">
        <form class="address-form mt-3 p-4 shadow rounded " id="address-form">
            @csrf
            <input type="hidden" name="address_id" id="address_id">

                <h4 class="fw-bold text-primary mb-3">{{ __('messages.address_details') }}</h4>
                <div class="row">
                    <div class="col-md-6">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="full_name" id="full_name" placeholder="{{ __('messages.full_name') }}" required>
                            <label for="full_name">{{ __('messages.full_name') }}</label>
                            <div class="text-danger" id="error-full_name"></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                             <div class="form-floating mb-3">
                                <select class="form-select" name="dial_code" id="dial_code" required>
                                    <option value="0">{{ __('messages.dial_code') }}</option>
                                    <option value="+971">+971</option>
                                    
                                </select>
                                <label for="state_id">{{ __('messages.dial_code') }}</label>
                                <div class="text-danger" id="error-state_id"></div>
                            </div>
                        
                    </div>
                    <div class="col-md-8">
                        <div class="form-floating mb-3">
                            <input  min="0" type="number" class="form-control" name="phone" id="phone" placeholder="Phone" required>
                            <label for="phone">{{ __('messages.phone') }}</label>
                            <div class="text-danger" id="error-phone"></div>
                        </div>
                    </div>
                </div>
                
               
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="country_id" id="country_id" required>
                                <option value="0">{{ __('messages.select_country') }}</option>
                                @foreach ($countries as $cnt)
                                    <option value="{{ $cnt->id }}">{{ $cnt->name }}</option>
                                @endforeach
                            </select>
                            <label for="country_id">{{ __('messages.country') }}</label>
                            <div class="text-danger" id="error-country_id"></div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="state_id" id="state_id" required>
                                <option value="0">{{ __('messages.select_state') }}</option>
                                @foreach ($states as $st)
                                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                                @endforeach
                            </select>
                            <label for="state_id">{{ __('messages.state') }}</label>
                            <div class="text-danger" id="error-state_id"></div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="city_id" id="city_id" required>
                                <option value="0">{{ __('messages.select_city') }}</option>
                                @foreach ($cities as $ct)
                                    <option value="{{ $ct->id }}">{{ $ct->name }}</option>
                                @endforeach
                            </select>
                            <label for="city_id">{{ __('messages.city') }}</label>
                            <div class="text-danger" id="error-city_id"></div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="address_type" id="address_type" required>
                                <option value="Home">{{ __('messages.home') }}</option>
                                <option value="Office">{{ __('messages.office') }}</option>
                            </select>
                            <label for="address_type">{{ __('messages.address_type') }}</label>
                            <div class="text-danger" id="error-address_type"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="form-group" value = "{{$address ?? ''}}">

                    <x-elements.map-location  
                    addressFieldName="address"
                    :lat="$latitude ?? ''"
                    :lng="$longitude ?? ''"
                    :address="$address ?? ''"
                    
                    />
                </div>
            </div>
        </div>
        
                <div class="text-end">
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded">{{ __('messages.save_address') }}</button>
                </div>
            
        </form>

        </div>
      </div>
    </div><!-- /.modal-dialog -->
  </div><!-- /.quickview position-fixed -->
            <!--End Body Container-->
@endsection 
<script>
document.addEventListener("DOMContentLoaded", function () {
    const shippingCheckbox = document.getElementById("ship_different_address");
    const shippingContainer = document.getElementById("shipping-address-container");

    shippingCheckbox.addEventListener("change", function () {
        if (this.checked) {
            shippingContainer.innerHTML = `
                <div class="billing-info__wrapper mt-2">
                    <h4>SHIPPING DETAILS</h4>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="shipping_first_name" id="shipping_first_name" placeholder="First Name">
                                <label for="shipping_first_name">First Name</label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="shipping_last_name" id="shipping_last_name" placeholder="Last Name">
                                <label for="shipping_last_name">Last Name</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="search-field my-3">
                                <div class="form-label-fixed hover-container">
                                    <label for="shipping-country" class="form-label">Country / Region*</label>
                                    <div class="js-hover__open">
                                        <input type="text" class="form-control form-control-lg search-field__actor " 
                                            id="shipping-country" name="shipping_country"  placeholder="Choose a location...">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="shipping_address" id="shipping_address" placeholder="Street Address *">
                                <label for="shipping_address">Street Address *</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="shipping_city" id="shipping_city" placeholder="Town / City *">
                                <label for="shipping_city">Town / City *</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="shipping_zip" id="shipping_zip" placeholder="Postcode / ZIP *">
                                <label for="shipping_zip">Postcode / ZIP *</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="shipping_province" id="shipping_province" placeholder="Province *">
                                <label for="shipping_province">Province *</label>
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-floating my-3">
                                <input type="text" class="form-control" name="shipping_phone" id="shipping_phone" placeholder="Phone *">
                                <label for="shipping_phone">Phone *</label>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            shippingContainer.innerHTML = ""; // Remove the shipping form
        }
    });

    document.getElementById('checkout_address').addEventListener('change', function () {
    let selectedOption = this.options[this.selectedIndex];
    let addressData = selectedOption.getAttribute('data-address');

    console.log("Raw address data:", addressData);

    if (addressData) {
        try {
            let address = JSON.parse(addressData); // Parse JSON
            console.log("Parsed address:", address);


            // Populate the form fields
            let fullName = address.full_name || '';
            let nameParts = fullName.trim().split(' ');

            let firstName = nameParts.shift() || ''; 
            let lastName = nameParts.join(' ') || '';

            document.getElementById('checkout_first_name').value = firstName;
            document.getElementById('checkout_last_name').value = lastName;
            document.getElementById('checkout_company_name').value = address.address || '';
            document.getElementById('checkout_street_address').value = address.street || '';
            document.getElementById('checkout_city').value = address.city || '';
            document.getElementById('checkout_zipcode').value = address.zip_code || '';
            document.getElementById('checkout_province').value = address.state || '';
            document.getElementById('checkout_phone').value = address.phone || '';
            // document.getElementById('checkout_email').value = address.email || '';

        } catch (error) {
            console.error("JSON Parse Error:", error, "Received Data:", addressData);
        }
    }
});

});
</script>

