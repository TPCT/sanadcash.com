@extends('layouts.main')

@section('title', __("site.Contact Us"))
@section('id', 'BookADeno')

@section('content')
    <x-layout.header-image title="{{__('site.Contact Us')}}"></x-layout.header-image>
    <section>
        <div class="container joinUs-container">
            <div class="d-flex flex-column justify-content-end">
                <h2>@lang('site.CONTACT_US_LEFT_TITLE')</h2>
                @if (app(\App\Settings\Site::class)->address)
                    <div class="contact-box">
                        <div>
                            <img src="{{asset('/images/icons/office-chair 1.png')}}" alt="" srcset="">
                        </div>
                        <p>@lang('site.Office'): {{app(\App\Settings\Site::class)->address[$language]}}</p>
                    </div>
                @endif

                @if (app(\App\Settings\Site::class)->email)
                    <div class="contact-box">
                        <div>
                            <img src="{{asset('/images/icons/mail 1.png')}}" alt="" srcset="">
                        </div>
                        <p>@lang('site.Email'): {{app(\App\Settings\Site::class)->email}}</p>
                    </div>
                @endif

                @if(app(\App\Settings\Site::class)->support_email)
                    <div class="contact-box">
                        <div>
                            <img src="{{asset('/images/icons/support (1) 1.png')}}" alt="" srcset="">
                        </div>
                        <p>@lang('site.Support Email'): {{app(\App\Settings\Site::class)->support_email}}</p>
                    </div>
                @endif

                <iframe class="joinUs-map" src="https://maps.google.com/maps?q={{app(\App\Settings\Site::class)->headquarter_latitude}},{{app(\App\Settings\Site::class)->headquarter_longitude}}&hl=en&z=14&amp;output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div class="container">
                <iframe class="w-100" sandbox="allow-top-navigation allow-scripts allow-forms" width='610px' height='700px' src='https://us.bigin.online/org798892501/forms/new-form-with-source' id="contact-us-iframe"></iframe>
            </div>
        </div>
    </section>

@endsection
