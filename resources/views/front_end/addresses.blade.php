@extends('front_end.template.layout')
@section('content')

<main>
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
      <h2 class="page-title">{{ __('auth.addresses') }}</h2>
      <div class="row">
        <div class="col-lg-3">
          <ul class="account-nav">
            <li><a href="{{route('userdashboard')}}" class="menu-link menu-link_us-s">{{ __('auth.dashboard') }}</a></li>
            <li><a href="{{route('myorders')}}" class="menu-link menu-link_us-s">{{ __('auth.orders') }}</a></li>
            <li><a href="{{route('myaddresses')}}" class="menu-link menu-link_us-s menu-link_active">{{ __('auth.addresses') }}</a></li>
            <li><a href="{{route('editprofile')}}" class="menu-link menu-link_us-s">{{ __('auth.account_details') }}</a></li>
            <li><a href="{{route('mywishlist')}}" class="menu-link menu-link_us-s">{{ __('auth.wishlist') }}</a></li>
            <li><a href="javascript:void(0)" onclick="showAlertModal('{{ __('auth.logout') }}', '{{ __('auth.logout_confirm') }}', '{{ route('logoutuser') }}')" class="menu-link menu-link_us-s">{{ __('auth.logout') }}</a></li>
          </ul>
        </div>
        <div class="col-lg-9">
          <div class="page-content my-account__address">
            <button type="button" data-bs-toggle="modal" data-bs-target="#shipping" class="btn btn-primary mb-3">{{ __('auth.add_new_address') }}</button>
            <p class="notice">{{ __('auth.default_checkout_addresses') }}</p>
            <div class="my-account__address-list">
              
               @foreach($addresses as $address)
               <div class="my-account__address-item">
                <div class="my-account__address-item__title w-100">
                  <h5>{{ __('auth.billing_address') }}</h5>
                  <div class="d-flex gap-2">
                     <a href="javascript:void(0);" class="delete-address" data-id="{{ $address->id }}" style="color: #c32929;">{{ __('auth.delete') }}</a>
                    <a href="javascript:void(0);" class="edit-address" data-id="{{ $address->id }}">{{ __('auth.edit') }}</a>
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
                      <input class="form-check-input form-check-input_fill" {{($address->is_default==1)?'checked':''}} data-id="{{ $address->id }}"  name="addD" checked="" type="radio" value="" id="deag1">
                      <label class="form-check-label" for="deag1">{{ __('auth.make_as_default') }}</label>
                    </div>
                  </div>
                </div>
            </div>
                @endforeach
              
             
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <div class="mb-5 pb-xl-5"></div>

    <!-- Quick View -->
    <div class="modal fade" id="shipping" tabindex="-1">
    <div class="modal-dialog quick-view modal-dialog-centered">
      <div class="modal-content">
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        <div class="p-4">
        <form class="address-form mt-3 p-4 shadow rounded " id="address-form">
            @csrf
            <input type="hidden" name="address_id" id="address_id">

                <h4 class="fw-bold text-primary mb-3">{{ __('auth.address_details') }}</h4>
                <div class="row">
                    <div class="col-md-6">
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" name="full_name" id="full_name" placeholder="{{ __('auth.full_name') }}" required>
                            <label for="full_name">{{ __('auth.full_name') }}</label>
                            <div class="text-danger" id="error-full_name"></div>
                        </div>
                    </div>
                    <div class="col-md-4">
                             <div class="form-floating mb-3">
                                <select class="form-select" name="dial_code" id="dial_code" required>
                                    <option value="0">{{ __('auth.dial_code') }}</option>
                                    <option value="+971">+971</option>
                                    
                                </select>
                                <label for="state_id">{{ __('auth.dial_code') }}</label>
                                <div class="text-danger" id="error-state_id"></div>
                            </div>
                        
                    </div>
                    <div class="col-md-8">
                        <div class="form-floating mb-3">
                            <input type="number" class="form-control" name="phone" id="phone" placeholder="{{ __('auth.phone') }}"  min="0" required>
                            <label for="phone">{{ __('auth.phone') }}</label>
                            <div class="text-danger" id="error-phone"></div>
                        </div>
                    </div>
                </div>
                
               
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="country_id" id="country_id" required>
                                <option value="0">{{ __('auth.select_country') }}</option>
                                @foreach ($countries as $cnt)
                                    <option value="{{ $cnt->id }}">{{ $cnt->name }}</option>
                                @endforeach
                            </select>
                            <label for="country_id">{{ __('auth.country') }}</label>
                            <div class="text-danger" id="error-country_id"></div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="state_id" id="state_id" required>
                                <option value="0">{{ __('auth.select_state') }}</option>
                                @foreach ($states as $st)
                                    <option value="{{ $st->id }}">{{ $st->name }}</option>
                                @endforeach
                            </select>
                            <label for="state_id">{{ __('auth.state') }}</label>
                            <div class="text-danger" id="error-state_id"></div>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="city_id" id="city_id" required>
                                <option value="0">{{ __('auth.select_city') }}</option>
                                @foreach ($cities as $ct)
                                    <option value="{{ $ct->id }}">{{ $ct->name }}</option>
                                @endforeach
                            </select>
                            <label for="city_id">{{ __('auth.city') }}</label>
                            <div class="text-danger" id="error-city_id"></div>
                        </div>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-floating mb-3">
                            <select class="form-select" name="address_type" id="address_type" required>
                                <option value="Home">{{ __('auth.home') }}</option>
                                <option value="Office">{{ __('auth.office') }}</option>
                            </select>
                            <label for="address_type">{{ __('auth.address_type') }}</label>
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
                    <button type="submit" class="btn btn-primary px-4 py-2 rounded">{{ __('auth.save_address') }}</button>
                </div>
            
        </form>

        </div>
      </div>
    </div><!-- /.modal-dialog -->
  </div><!-- /.quickview position-fixed -->
@endsection 