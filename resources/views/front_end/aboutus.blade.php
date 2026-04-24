@extends('front_end.template.layout')
@section('content')
<main>
    <div class="mb-4 pb-4"></div>
    <section class="about-us container">
      <div class="mw-930">
        <h2 class="page-title"> {{ __('messages.about_page_tittle') }}</h2>
      </div>
      @php
      $about_image = \App\Models\AboutusPageSetting::where('meta_key', 'about_image')->first();
                    
      $about_image = $about_image && $about_image->meta_value  ? $about_image->meta_value    : '';
      @endphp
      <div class="about-us__content pb-5 mb-5">
        
        <div class="mw-930">
          @php
    $locale = app()->getLocale();

    $our_story_title_en = \App\Models\AboutusPageSetting::where('meta_key', 'our_story_title')->first();
    $our_story_title_ar = \App\Models\AboutusPageSetting::where('meta_key', 'our_story_title_ar')->first();

    $our_story_description_en = \App\Models\AboutusPageSetting::where('meta_key', 'our_story_description')->first();
    $our_story_description_ar = \App\Models\AboutusPageSetting::where('meta_key', 'our_story_description_ar')->first();

    $our_story_date_setting = \App\Models\AboutusPageSetting::where('meta_key', 'our_story_date')->first();

    // Decide values based on locale
    $our_story_title = $locale === 'ar' ? ($our_story_title_ar->meta_value ?? '') : ($our_story_title_en->meta_value ?? '');
    $our_story_description = $locale === 'ar' ? ($our_story_description_ar->meta_value ?? '') : ($our_story_description_en->meta_value ?? '');
    $our_story_date = $our_story_date_setting && $our_story_date_setting->meta_value ? $our_story_date_setting->meta_value : '';
@endphp

        @php
                                    
       

        



        
        @endphp
          
           {!! $our_story_description !!}
          <div class="row mb-3">
          @php
                                    
              $our_vision_title = \App\Models\AboutusPageSetting::where('meta_key', 'our_vision_title')->first();
              $our_vision_description = \App\Models\AboutusPageSetting::where('meta_key', 'our_vision_description')->first();
              

              $our_vision_title = $our_vision_title && $our_vision_title->meta_value  ? $our_vision_title->meta_value    : '';
              $our_vision_description = $our_vision_description && $our_vision_description->meta_value   ? $our_vision_description->meta_value   : '';
          @endphp 
            
          </div>
        </div>
        @php
                                    
            $founder_date = \App\Models\AboutusPageSetting::where('meta_key', 'founder_date')->first();
            $founder_title = \App\Models\AboutusPageSetting::where('meta_key', 'founder_title')->first();
            $founder_description = \App\Models\AboutusPageSetting::where('meta_key', 'founder_description')->first();
            $founder_image = \App\Models\AboutusPageSetting::where('meta_key', 'founder_image')->first();
            
            $founder_image = $founder_image && $founder_image->meta_value  ? $founder_image->meta_value    : '';
            $founder_date = $founder_date && $founder_date->meta_value  ? $founder_date->meta_value    : '';
            $founder_title = $founder_title && $founder_title->meta_value   ? $founder_title->meta_value   : '';
            $founder_description = $founder_description && $founder_description->meta_value   ? $founder_description->meta_value   : '';
        @endphp 
        
      </div>
    </section>
    
  
   
  </main>

  <div class="mb-5 pb-xl-5"></div>
@endsection 