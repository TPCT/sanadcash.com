@extends('layouts.main')

@section('title', __("site.About Us"))
@section('id', 'AboutUs')

@section('content')
    <x-layout.header-image title="{{__('site.About Us')}}"></x-layout.header-image>
    @if ($about_us_first_section)
        <section class="aboutUs-1st-section">
            <div class="container aboutUs-1st-section-container">
                <div>
                    <h2>{{$about_us_first_section->title}}</h2>
                    {!! $about_us_first_section->description !!}
                </div>
                <div>
                    <img src="{{asset('/storage/' . $about_us_first_section->media)}}" alt="" srcset="" />
                </div>
            </div>
        </section>
    @endif

    @if ($about_us_second_section)
        <section class="aboutUs-2nd-section">
            <div class="container aboutUs-2nd-section-container">
                <div class="container">
                    <img src="{{asset('/storage/' . $about_us_second_section->media)}}" alt="" srcset="" />
                </div>
                <div class="container">
                    <h2>{{$about_us_second_section->title}}</h2>
                    {!! $about_us_second_section->description !!}
                </div>
            </div>
        </section>
    @endif

    @if($about_us_third_section)
        <section class="aboutUs-3rd-section">
            <div class="container aboutUs-3nd-section-container">
                <h2>{{$about_us_third_section->title}}</h2>
                <div class="story-cards">
                    @foreach($about_us_third_section->features as $feature_id => $feature)
                        <div class="story-card">
                            <div class="mission-vision-icon">
                                <img src="{{asset('/storage/' . $feature['image'])}}" alt="" />
                            </div>
                            <h3>{{$feature['title'][$language]}}</h3>
                            {!! $feature['description'][$language] !!}
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($about_us_fourth_section)
        <section class="aboutUs-4th-section">
            <div class="container aboutUs-4th-section-container">
                <div>
                    <h2>{{$about_us_fourth_section->title}}</h2>
                    {!! $about_us_fourth_section->description !!}
                </div>
                <div class="aboutUs-4th-section-main-img-outerBox">
                    <img
                            class="aboutUs-4th-section-main-img"
                            src="{{asset('/storage/' . $about_us_fourth_section->media)}}"
                            alt=""
                    />
                    @if ($about_us_fourth_section->features && count($about_us_fourth_section->features))
{{--                        <div class="aboutUs-4th-section-main-img-innerBox">--}}
{{--                            <div class="aboutUs-4th-section-main-img-innerBox-logo">--}}
{{--                                <img--}}
{{--                                        src="{{asset('/storage/' . $about_us_fourth_section->features[0]['image'])}}"--}}
{{--                                        alt=""--}}
{{--                                />--}}
{{--                            </div>--}}
{{--                            <div>--}}
{{--                                <span>{{$about_us_fourth_section->features[0]['title'][$language]}}</span>--}}
{{--                                {!! $about_us_fourth_section->features[0]['description'][$language] !!}--}}
{{--                            </div>--}}
{{--                        </div>--}}
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if ($about_us_clients_section)
        <section class="aboutUs-5th-section">
            <div class="container aboutUs-5th-section-container">
                <p>{{$about_us_clients_section->title}}</p>
                <h2>{{$about_us_clients_section->second_title}}</h2>
            </div>
            <div class="container logos-slider">
                @foreach($about_us_clients_section->slides as $slide_id => $slide)
                    <div class="logos-card">
                        <div class="logo-icon">
                            <img src="{{asset('/storage/' . $slide['image'])}}" alt="" />
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection

@push('script')
    <script>
        $(".logos-slider").slick({
            arrows: false,
            speed: 700,
            dots: false,
            infinite: true,
            slidesToShow: 6,
            slidesToScroll: 1,
            rtl: {{$rtl}},
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 5,
                        dots:true,

                    },
                },
                {
                    breakpoint: 990,
                    settings: {
                        slidesToShow: 3,
                        dots:true,

                    },
                },
                {
                    breakpoint: 767,
                    settings: {
                        slidesToShow: 2,
                        dots:true,

                    },
                },
                {
                    breakpoint: 575,
                    settings: {
                        slidesToShow: 2,
                        dots:true,

                    },
                },
            ],
        });
    </script>
@endpush