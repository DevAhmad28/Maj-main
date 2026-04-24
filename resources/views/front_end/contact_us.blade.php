@extends('front_end.template.layout')
@section('content')
<main>
    <div class="mb-4 pb-4"></div>
    <section class="contact-us container">
      <div class="mw-930">
        <h2 class="page-title">{{ __('messages.contact_us') }}</h2>
      </div>
    </section>
    
    <section class="google-map mb-5">
      <h2 class="d-none">{{ __('messages.contact_us') }}</h2>
      <!-- <div id="map" class="google-map__wrapper"></div> -->
    </section>

    <section class="contact-us container">
      <div class="mw-930">
        <div class="row mb-5">
          <div class="col-lg-6">
            <h3 class="mb-4">{{ __('messages.store') }} </h3>
            <p class="mb-4">{{$detailssite->location}}</p>
            <p class="mb-4">{{$detailssite->email}}<br> {{$detailssite->mobile}}</p>
          </div>
         
        </div>
        <div class="contact-us__form">
          <form action="{{ route('contactusstore') }}" method="POST" id="contact-form" name="contact-us-form" class="needs-validation" novalidate>
            @csrf
            <h3 class="mb-5">{{ __('messages.get_in_touch') }}</h3>
            <div class="form-floating my-4">
              <input type="text" class="form-control" id="ContactFormName" name="name" placeholder="{{ __('messages.name') }} *" required>
              <label for="contact_us_name">{{ __('messages.name') }} *</label>
              <span class="error_msg" id="name_error"></span>
            </div>
            <div class="form-floating my-4">
              <input type="email" class="form-control" id="ContactFormEmail" name="email" placeholder="{{ __('messages.email') }} *" required>
              <label for="contact_us_name">{{ __('messages.email') }} *</label>
              <span class="error_msg" id="email_error"></span>
            </div>
            <div class="form-floating my-4">
              <input  class="form-control" type="tel" id="ContactFormPhone" name="phone" pattern="[0-9\-]*" placeholder="{{ __('messages.phone') }}" placeholder="Email address *" required>
              <label for="contact_us_name">{{ __('messages.phone') }} *</label>
              <span class="error_msg" id="phone_error"></span>
            </div>
            <div class="form-floating my-4">
              <input type="text" class="form-control" id="ContactSubject" name="subject" placeholder="{{ __('messages.subject') }} *" required>
              <label for="contact_us_name">{{ __('messages.subject') }} *</label>
              <span class="error_msg" id="subject_error"></span>
            </div>
            <div class="my-4">
              <textarea class="form-control form-control_gray" id="ContactFormMessage" name="message" placeholder="{{ __('messages.message') }}" cols="30" rows="8" required></textarea>
              <span class="error_msg" id="message_error"></span>
            </div>
            <div class="my-4">
              <button type="submit" class="btn btn-primary">{{ __('messages.submit') }}</button>
            </div>
          </form>
        </div>
      </div>
    </section>
  </main>

  <div class="mb-5 pb-xl-5"></div>
@endsection 