@extends('layouts.main')

@section('title', __("site.Book A Demo"))
@section('id', 'BookADeno')

@section('content')
    <x-layout.header-image title="{{__('site.Book A Demo')}}"></x-layout.header-image>
    <section>
        <div class="container joinUs-container">
            <div class="d-flex flex-column justify-content-end">
                <h2>@lang('site.BOOK_A_DEMO_FORM_LEFT_TITLE')</h2>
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

                <iframe class="joinUs-map" src="https://maps.google.com/maps?q={{app(\App\Settings\Site::class)->headquarter_latitude}},{{app(\App\Settings\Site::class)->headquarter_longitude}}&hl=es&z=14&amp;output=embed" width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
            <div>
                <form action="" method="post" class="join-us-form">
                    @csrf
                    <h2>@lang('site.BOOK_A_DEMO_FORM_RIGHT_TITLE')</h2>

                    @if($success_message = session('success'))
                        <div class="my-3 alert alert-success">
                            <span class="">{{$success_message}}</span>
                        </div>
                    @endif

                    <div class="container join-us-form-inputs">
                        <div class="form-group">
                            <label for="company_name">@lang('site.Company Name')*</label>
                            <div class="input-group has-validation">
                                <input name="company_name" id="company_name" type="text" class="form-control" value="{{old('company_name')}}">
                                @error('company_name')
                                    <div class="invalid-feedback">
                                        {{$message}}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="first_name">@lang('site.First Name')*</label>
                            <div class="input-group has-validation">
                                <input name="first_name" id="first_name" type="text" class="form-control" value="{{old('first_name')}}">
                                @error('first_name')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="last_name">@lang('site.Last Name')*</label>
                            <div class="input-group has-validation">
                                <input name="last_name" id="last_name" type="text" class="form-control" value="{{old('last_name')}}">
                                @error('last_name')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">@lang('site.Email')*</label>
                            <div class="input-group has-validation">
                                <input name="email" id="email" type="email" class="form-control" value="{{old('email')}}">
                                @error('email')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="mobile">@lang('site.Mobile')*</label>
                            <div class="input-group has-validation">
                                <input name="mobile" id="mobile" type="text" class="form-control" value="{{old('mobile')}}">
                                @error('mobile')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="where_did_you_heard_about_us">@lang('site.Where did you hear about us')?</label>
                            <div class="input-group has-validation">
                                <select name="where_did_you_heard_about_us" id="where_did_you_heard_about_us" class="form-control">
                                    @foreach($where_did_you_heard_about_us as $item)
                                        <option value="{{$item->id}}">{{$item->title}}</option>
                                    @endforeach
                                </select>
                            </div>
                            @error('$where_did_you_heard_about_us')
                                <div class="invalid-feedback">
                                    {{$message}}
                                </div>
                            @enderror
                        </div>
                    </div>

                    @if (app(\App\Settings\Site::class)->enable_captcha)
                        <div class="form-group mb-2">
                            {!! \Anhskohbo\NoCaptcha\Facades\NoCaptcha::display() !!}
                            @if ($errors->has('g-recaptcha-response'))
                                <span class="text-danger">
                                <strong>{{ $errors->first('g-recaptcha-response') }}</strong>
                            </span>
                            @endif
                        </div>
                    @endif

                    <button class="main-btn">@lang('site.Submit')</button>
                </form>

            </div>
        </div>
    </section>

@endsection
