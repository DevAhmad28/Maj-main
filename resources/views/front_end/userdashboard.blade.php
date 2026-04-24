@extends('front_end.template.layout')
@section('content')
<main>
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
      <h2 class="page-title">{{ __('auth.my_account') }}</h2>
      <div class="row">
        <div class="col-lg-3">
          <ul class="account-nav">
            <li><a href="{{route('userdashboard')}}" class="menu-link menu-link_us-s menu-link_active">{{ __('auth.dashboard') }}</a></li>
            <li><a href="{{route('myorders')}}" class="menu-link menu-link_us-s">{{ __('auth.orders') }}</a></li>
            <li><a href="{{route('myaddresses')}}" class="menu-link menu-link_us-s">{{ __('auth.addresses') }}</a></li>
            <li><a href="{{route('editprofile')}}" class="menu-link menu-link_us-s">{{ __('auth.account_details') }}</a></li>
            <li><a href="{{route('mywishlist')}}" class="menu-link menu-link_us-s">{{ __('auth.wishlist') }}</a></li>
            <li><a href="javascript:void(0)" onclick="showAlertModal('{{ __('auth.logout') }}', '{{ __('auth.logout_confirm') }}', '{{ route('logoutuser') }}')" class="menu-link menu-link_us-s">{{ __('auth.logout') }}</a></li>
          </ul>
        </div>
        <div class="col-lg-9">
          <div class="page-content my-account__dashboard">
            <p>{{ __('auth.greeting') }} <strong>{{ Auth::user()->name }}</strong> (not <strong>{{ Auth::user()->name }}?</strong> <a href="javascript:void(0)" onclick="showAlertModal('{{ __('auth.logout') }}', '{{ __('auth.logout_confirm') }}', '{{ route('logoutuser') }}')">{{ __('auth.logout') }}</a>)</p>
            <!-- <p>From your account dashboard you can view your <a class="unerline-link" href="{{route('myorders')}}">recent orders</a>, manage your <a class="unerline-link" href="{{route('myaddresses')}}">shipping and billing addresses</a>, and <a class="unerline-link" href="{{route('editprofile')}}">edit your password and account details.</a></p> -->
               <p>{!! __('auth.dashboard_intro', [
              'orders' => route('myorders'),
              'addresses' => route('myaddresses'),
              'details' => route('editprofile')
            ]) !!}</p>
          </div>
        </div>
      </div>
    </section>
  </main>

  <div class="mb-5 pb-xl-5"></div>
@endsection 