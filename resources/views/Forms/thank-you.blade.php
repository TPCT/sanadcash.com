@extends('layouts.main')

@section('title', __("site.Thank You"))
@section('id', 'BookADeno')

@section('content')
    <x-layout.header-image title="{{__('site.Contact Us')}}"></x-layout.header-image>
    <section class="d-flex align-items-center justify-content-center" id="message-container">
        <div class="m-3 p-5" id="message">
            <h2 class="text-center">@lang('site.THANK YOU FOR CONTACT US')</h2>
            <p>@lang('site.WE WILL CONTACT YOU SOON')</p>
        </div>
    </section>
@endsection