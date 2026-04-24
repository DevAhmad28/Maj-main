@extends('front_end.template.layout')
@section('content')
<main>
    <div class="mb-4 pb-4"></div>
    <section class="about-us container">
      <div class="mw-930">
        <h2 class="page-title">{!! app()->getLocale() === 'ar' ? $record->title_ar : $record->title_en !!}</h2>
      </div>
      <div class="about-us__content pb-5 mb-5">

                                  {!! app()->getLocale() === 'ar' ? $record->desc_ar : $record->desc_en !!}
                              
                                </div>
                                </section>
</main>
@endsection 