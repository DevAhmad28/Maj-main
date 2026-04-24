@extends('front_end.template.layout')
@section('content')
<style>
    .text-danger {
  color: #6a0c05 !important;
}
</style>
<main>
    <div class="mb-4 pb-4"></div>
    <section class="my-account container">
      <h2 class="page-title">{{ __('auth.account_details') }}</h2>
      <div class="row">
        <div class="col-lg-3">
          <ul class="account-nav">
            <li><a href="{{route('userdashboard')}}" class="menu-link menu-link_us-s">{{ __('auth.dashboard') }}</a></li>
            <li><a href="{{route('myorders')}}" class="menu-link menu-link_us-s">{{ __('auth.orders') }}</a></li>
            <li><a href="{{route('myaddresses')}}" class="menu-link menu-link_us-s">{{ __('auth.addresses') }}</a></li>
            <li><a href="{{route('editprofile')}}" class="menu-link menu-link_us-s menu-link_active">{{ __('auth.account_details') }}</a></li>
            <li><a href="{{route('mywishlist')}}" class="menu-link menu-link_us-s">{{ __('auth.wishlist') }}</a></li>
            <li><a href="javascript:void(0)" onclick="showAlertModal('{{ __('auth.logout') }}', '{{ __('auth.logout_confirm') }}', '{{ route('logoutuser') }}')" class="menu-link menu-link_us-s">{{ __('auth.logout') }}</a></li>
          </ul>
        </div>
        <div class="col-lg-9">
          <div class="page-content my-account__edit">
            <div class="account-details">
              <form name="account_edit_form" id="update-profile-form" class="needs-validation" novalidate>
                @csrf
                <div class="row">
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="text" class="form-control" name="name" id="input-firstname" value="{{ $user->name }}" placeholder="{{ __('auth.name') }}" required>
                      <label for="account_first_name">{{ __('auth.name') }}</label>
                    </div>
                  </div>
                 
                 
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="email" class="form-control" name="email" id="input-email" value="{{ $user->email }}" placeholder="{{ __('auth.email') }}" required readonly>
                      <label for="account_email">{{ __('auth.email') }}</label>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="my-3">
                      <h5 class="text-uppercase mb-0">{{ __('auth.password_change') }}</h5>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="password" class="form-control" name="account_current_password" id="account_current_password" placeholder="{{ __('auth.current_password') }}" >
                      <label for="account_current_password">{{ __('auth.current_password') }}</label>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="password" class="form-control" name="account_new_password" id="account_new_password" placeholder="{{ __('auth.new_password') }}" >
                      <label for="account_new_password">{{ __('auth.new_password') }}</label>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="form-floating my-3">
                      <input type="password" class="form-control" data-cf-pwd="#account_new_password" name="account_new_password_confirmation" id="account_new_password_confirmation" placeholder="Confirm new password" >
                      <label for="account_confirm_password">{{ __('auth.confirm_new_password') }}</label>
                      <div class="invalid-feedback">{{ __('auth.passwords_do_not_match') }}</div>
                    </div>
                  </div>
                  <div class="col-md-12">
                    <div class="my-3">
                      <button class="btn btn-primary">{{ __('auth.save_changes') }}</button>
                    </div>
                  </div>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <div class="mb-5 pb-xl-5"></div>
@endsection 