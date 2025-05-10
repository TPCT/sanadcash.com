@extends('layouts.main')

@section('title', '')

@section('id', 'Home')

@section('content')
    @if ($homepage_intro_section)
        <section class="Home-1st-section" >
            <div class="container Home-1st-section-container">
                <div class="" data-wow-duration="3s">
                    <h2>
                        {!! $homepage_intro_section->title !!} <span>{!! $homepage_intro_section->second_title !!}</span>
                    </h2>
                    {!! $homepage_intro_section->description !!}
                    @if ($homepage_intro_section->buttons && count($homepage_intro_section->buttons))
                        <a href="{{$homepage_intro_section->buttons[0]['url'][$language]}}">
                            <button class="main-btn">{{$homepage_intro_section->buttons[0]['text'][$language]}}</button>
                        </a>
                    @endif
                </div>
                <div class="" data-wow-duration="3s">
                    <img src="{{asset('/storage/' . $homepage_intro_section->media)}}" alt="" srcset="" />
                </div>
            </div>
        </section>
    @endif

    @if ($homepage_clients_slider)
        <section class="Home-2nd-section">
            <div class="container Home-2nd-section-container">
                <div class="container section-Topic-container">
                    <h2>{{$homepage_clients_slider->title}}</h2>
                </div>
                <div class="container logos-slider">
                    @foreach($homepage_clients_slider->slides as $slide)
                        <div class="logos-card">
                            <div class="logo-icon">
                                <img src="{{asset('/storage/' . $slide['image'])}}" alt="" />
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($homepage_second_section)
        <section class="Home-3rd-section">
            <div class="container Home-3rd-section-container">
                <div>
                    <h2>{{$homepage_second_section->title}}</h2>
                    {!! $homepage_second_section->description !!}
                    <div class="Home-3rd-section-boxes">
                        @foreach($homepage_second_section->features as $feature)
                            <div class="home-box">
                                <h2>{{$feature['title'][$language]}}</h2>
                                {!! $feature['description'][$language] !!}
{{--                                <img--}}
{{--                                        src="{{asset('/images/icons/HyperSpend_Logo_inverted (1) 3.png')}}"--}}
{{--                                        alt=""--}}
{{--                                />--}}
                            </div>
                        @endforeach
                    </div>
                    <div class="Home-3rd-section-last-p">
                        {!! $homepage_second_section->content !!}
                    </div>
                </div>
                <img src="{{asset('/storage/' . $homepage_second_section->media)}}" alt="" />
            </div>
        </section>
    @endif

    @if ($homepage_third_section)
        <div class="container section-Topic-container">
            <h2>{{$homepage_third_section->title}}</h2>
        </div>
        <section class="HowItWorks-2nd-Section d-flex justify-content-center">
            <div class="youtube-img-div">
                <iframe width="100%" height="500px"
                        src="{{$homepage_third_section->youtube_video_url}}"
                        title="YouTube video player" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen
                ></iframe>
            </div>
        </section>
    @endif

    @if ($homepage_fourth_section)
        <div class="container section-Topic-container mt-5">
{{--            <span>{{$homepage_fourth_section->title}}</span>--}}
{{--            <h2>{{$homepage_fourth_section->second_title}}</h2>--}}
{{--            {!! $homepage_fourth_section->description !!}--}}
        </div>

        <section class="Home-malti-section">
                @foreach($homepage_fourth_section->features as $index => $feature)
                <div class="container Home-malti-container">
                    <div class="ProductFeatuers-content">
                        <h2>{{$feature['title'][$language]}}</h2>
                        {!! $feature['description'][$language] !!}
                        <a href="{{$feature['link'][$language]}}"
                        >@lang('site.Read more')
                            <img
                                    class="readmore-arrow"
                                    src="{{asset('/images/icons/arrow-right.png')}}"
                                    alt=""
                            /></a>
                    </div>

                    <div class="ProductFeatuers-main-img">
                        <picture>
                            <img src="{{asset('/storage/' . $feature['image'])}}" alt="" />
                        </picture>
                    </div>
                </div>
            @endforeach
        </section>

        @if ($homepage_fourth_section->buttons && count($homepage_fourth_section->buttons))
            <div class="btn-container container d-flex justify-content-center mb-5">
                <a href="{{$homepage_fourth_section->buttons[0]['url'][$language]}}">
                    <button class="main-btn mt-5">{{$homepage_fourth_section->buttons[0]['text'][$language]}}</button>
                </a>
            </div>
        @endif

    @endif

    @if ($homepage_fifth_section)
{{--        <section class="Home-4th-section">--}}
{{--            <div class="Home-4th-section-box">--}}
{{--                <img--}}
{{--                        src="{{asset('/storage/' . $homepage_fifth_section->media)}}"--}}
{{--                        alt=""--}}
{{--                />--}}
{{--                <h2>{{$homepage_fifth_section->title}}</h2>--}}
{{--                <p>{{$homepage_fifth_section->second_title}}</p>--}}
{{--                @if ($homepage_fifth_section->buttons && count($homepage_fifth_section->buttons))--}}
{{--                    <a href="{{$homepage_fifth_section->buttons[0]['url'][$language]}}">--}}
{{--                        <button class="main-btn">{{$homepage_fifth_section->buttons[0]['text'][$language]}}</button>--}}
{{--                    </a>--}}
{{--                @endif--}}
{{--            </div>--}}
{{--        </section>--}}
    @endif

    @if ($homepage_testimonials_slider)
        <section class="HowItWorks-7th-section">
            <div class="container section-Topic-container mb-4">
                <h2>{{$homepage_testimonials_slider->title}}</h2>
            </div>
            <div class="position-relative">
                <div class="container Home-main-slider">
                    @foreach($homepage_testimonials_slider->slides as $slide_id => $slide)
                        <div class="Home-main-slider-card">
                            <div>
                                <img
                                        class="top-quote"
                                        src="{{asset('/images/icons/top quote (1).png')}}"
                                        alt=""
                                />
                                {!! $slide['review'][$language] !!}
                                <img
                                        class="bottom-quote"
                                        src="{{asset('/images/icons/bottom quote (2).png')}}"
                                        alt=""
                                />
                            </div>
                            <div class="Home-main-slider-card-box">
                                <div>
                                    <img src="{{asset('/storage/' . $slide['image'])}}" alt="" />
                                </div>
                                <div class="d-flex flex-column">
                                    <span>{{$slide['name'][$language]}}</span>
                                    @if ($slide['company'][$language])
                                        <span>{{$slide['company'][$language]}}</span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="sliderArrow container">
                    <img
                            class="prev"
                            src="{{asset('/images/icons/home main slider left arrow.png')}}"
                    />
                    <img
                            class="next"
                            src="{{asset('/images/icons/home main slider right arrow.png')}}"
                    />
                </div>
            </div>
        </section>
    @endif

    @if($homepage_sixth_section)
        <section class="HowItWorks-6th-section">
            <div class="container section-Topic-container mb-5">
                <h2>{{$homepage_sixth_section->title}}</h2>
                {!! $homepage_sixth_section->description !!}
                <img src="{{asset('/storage/' . $homepage_sixth_section->media)}}" alt="" srcset="" />
            </div>

            @if ($homepage_sixth_section->buttons)
                <div class="btns-box container d-flex justify-content-center gap-4">
                    @if (isset($homepage_sixth_section->buttons[0]))
                        <a class="secondary-btn" href="{{$homepage_sixth_section->buttons[0]['url'][$language]}}">
                            {{$homepage_sixth_section->buttons[0]['text'][$language]}}
                        </a>
                    @endif
                    @if (isset($homepage_sixth_section->buttons[1]))
                        <a href="{{$homepage_sixth_section->buttons[1]['url'][$language]}}">
                            <button class="secondary-btn">{{$homepage_sixth_section->buttons[1]['text'][$language]}}</button>
                        </a>
                    @endif
                </div>
            @endif
        </section>
    @endif
@endsection


@push('script')
    <script>
        $(".logos-slider").slick({
            arrows: false,
            speed: 700,
            dots: true,
            infinite: true,
            slidesToShow: 6,
            slidesToScroll: 6,
            autoplay: true,
            rtl: {{$rtl}},
            responsive: [
                {
                    breakpoint: 1200,
                    settings: {
                        slidesToShow: 5,
                        slidesToScroll: 5
                    },
                },
                {
                    breakpoint: 990,
                    settings: {
                        slidesToShow: 3,
                        slidesToScroll: 3
                    },
                },

                {
                    breakpoint: 767,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1,
                    },
                },
                {
                    breakpoint: 575,
                    settings: {
                        slidesToShow: 2,
                        slidesToScroll: 1,
                    },
                },
            ],
        });

        $(".Home-main-slider").slick({
            prevArrow: $(".prev"),
            nextArrow: $(".next"),
            arrows: true,
            speed: 700,
            dots: false,
            infinite: true,
            slidesToShow: 2,
            slidesToScroll: 1,
            rtl: {{$rtl}},
            responsive: [
                {
                    breakpoint: 1260,
                    settings: {
                        slidesToShow: 2,
                        arrows: false,
                        dots: true,
                    },
                },

                {
                    breakpoint: 990,
                    settings: {
                        slidesToShow: 2,
                        arrows: false,
                        dots: true,
                    },
                },

                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1,
                        slidesToScroll: 1,
                        arrows: false,
                        dots: true,
                    },
                },
            ],
        });
    </script>
@endpush
