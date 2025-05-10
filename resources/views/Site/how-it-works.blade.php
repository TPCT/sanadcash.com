@extends('layouts.main')

@section('title', __("site.How It Works"))
@section('id', 'HowItWorks')

@section('content')
    <x-layout.header-image title="{{__('site.How It Works')}}"></x-layout.header-image>

    @if ($how_it_works_first_section)
        <section class="HowItWorks-1st-Section">
            <div class="container section-Topic-container my-5">
                <h2>{!! $how_it_works_first_section->title !!}</h2>
                {!! $how_it_works_first_section->description !!}
            </div>
            <div class="container Blogs-Cards">
                @foreach($how_it_works_first_section->features ?? [] as $feature)
                    <div class="Blogs-card">
                        <div class="blog-card-icon">
                            <img src="{{asset('/storage/' . $feature['image'])}}" alt="">
                        </div>
                        <h2>{{$feature['title'][$language]}}</h2>
                        {!! $feature['description'][$language] !!}
                        <a href="{{$feature['link'][$language]}}">@lang('site.Get Started') <img class="readmore-arrow" src="{{asset('/images/icons/arrow-right.png')}}" alt=""></a>
                    </div>
                @endforeach
            </div>
        </section>

{{--        <section class="HowItWorks-2nd-Section d-flex justify-content-center">--}}
{{--            <div class="youtube-img-div">--}}
{{--                <iframe width="560" height="315" src="{{$how_it_works_first_section->youtube_video_url}}" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>         --}}
{{--            </div>--}}
{{--        </section>--}}
    @endif

    @if ($how_it_works_second_section)

        <section class="HowItWorks-3rd-Section">
            <div class="container HowItWorks-3rd-Section-container">
                <img class="container-3rd-img" src="{{asset('/storage/' . $how_it_works_second_section->media)}}" alt="" srcset="">
                <div>
                    <h2>{{$how_it_works_second_section->title}}</h2>
                    <div>
                        <div class="accordion accordion-flush" id="accordionFlushExample">
                            @foreach($how_it_works_second_section->features ?? [] as $feature_id => $feature)
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="flush-heading-{{$feature_id}}">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                                data-bs-target="#flush-{{$feature_id}}" aria-expanded="false"
                                                aria-controls="flush-{{$feature_id}}">
                                            {{$feature['title'][$language]}}
                                        </button>
                                    </h2>
                                    <div id="flush-{{$feature_id}}" class="accordion-collapse collapse"
                                         aria-labelledby="flush-headingOne" data-bs-parent="#accordionFlushExample">
                                        <div class="accordion-body">
                                            {!! $feature['description'][$language] !!}
                                        </div>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endif

    @if($how_it_works_third_section)
        <section class="HowItWorks-4th-Section">
            <div class="container HowItWorks-4th-Section-container">
                <div class="container section-Topic-container mb-4 ">
                    <h2> {{$how_it_works_third_section->title}} </h2>
                </div>
                <div class="HowItWorks-cards ">
                   @foreach($how_it_works_third_section->features ?? [] as $feature)
                        <div class="HowItWork-card d-flex justify-content-start text-center align-items-center flex-column">
                            <div class="HowItWork-card-icon-bg ">
                                <img src="{{asset('/storage/' . $feature['image'])}}" alt="">
                            </div>
                            <h3>{{$feature['title'][$language]}}</h3>
                            {!! $feature['description'][$language] !!}
                        </div>
                   @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($how_it_works_clients_section)
        <section class="HowItWorks-5th-section">
            <div class="container logos-slider">
                @foreach($how_it_works_clients_section->slides as $slide)
                    <div class="logos-card">
                        <div class="logo-icon">
                            <img src="{{asset('/storage/' . $slide['image'])}}" alt="">
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    @endif

    @if ($how_it_works_fifth_section)
        <section class="Pricing-4th-section pb-3">
            <div class="container section-Topic-container my-5">
                <h2>{{$how_it_works_fifth_section->title}}</h2>
                {!! $how_it_works_fifth_section->description !!}
            </div>

{{--the second faq--}}

            <div class="container d-flex faq-col-container">

                <div class="col-lg-6 col-12">
                    <div class="accordion accordion-flush" id="accordionFlushExampleLeft">
                        @foreach($faqs as $faq_index => $faq)
                            @continue($faq_index % 2 == 0)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-heading-t{{$faq_index}}">
                                    <button
                                            class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapse-t{{$faq_index}}"
                                            aria-expanded="false"
                                            aria-controls="flush-collapse-t{{$faq_index}}"
                                    >
                                        {{$faq->title}}
                                    </button>
                                </h2>
                                <div
                                        id="flush-collapse-t{{$faq_index}}"
                                        class="accordion-collapse collapse"
                                        aria-labelledby="flush-heading-t{{$faq_index}}"
                                        data-bs-parent="#accordionFlushExampleLeft"
                                >
                                    <div class="accordion-body">
                                        {!! $faq->description !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="accordion accordion-flush" id="accordionFlushExampleTwo">
                        @foreach($faqs as $faq_index => $faq)
                            @continue($faq_index % 2 == 1)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="flush-heading-{{$faq_index}}">
                                    <button
                                            class="accordion-button collapsed"
                                            type="button"
                                            data-bs-toggle="collapse"
                                            data-bs-target="#flush-collapse-{{$faq_index}}"
                                            aria-expanded="false"
                                            aria-controls="flush-collapse-{{$faq_index}}"
                                    >
                                        {{$faq->title}}
                                    </button>
                                </h2>
                                <div
                                        id="flush-collapse-{{$faq_index}}"
                                        class="accordion-collapse collapse"
                                        aria-labelledby="flush-heading-{{$faq_index}}"
                                        data-bs-parent="#accordionFlushExampleTwo"
                                >
                                    <div class="accordion-body">
                                        {!! $faq->description !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>



            <div class="container">
                <div class="section-4th-last-container">
                    {!! $how_it_works_fifth_section->content !!}
                    @if($how_it_works_fifth_section->buttons)
                        <a href="{{$how_it_works_fifth_section->buttons[0]['url'][$language]}}">
                            <button class="secondary-btn">{{$how_it_works_fifth_section->buttons[0]['text'][$language]}}</button>
                        </a>
                    @endif
                </div>
            </div>
        </section>
    @endif

    @if ($how_it_works_fourth_section)
        <section class="HowItWorks-6th-section">
            <div class="container section-Topic-container  ">
                <h2>{{$how_it_works_fourth_section->title}}</h2>
                {!! $how_it_works_fourth_section->description !!}
                <img src="{{asset('/storage/' . $how_it_works_fourth_section->media)}}" alt="" srcset="">
            </div>
            <div class="btns-box container d-flex justify-content-center gap-4 ">
                @if ($how_it_works_fourth_section->buttons[0])
                    <a class="main-btn" href="{{$how_it_works_fourth_section->buttons[0]['url'][$language]}}">
                        {{$how_it_works_fourth_section->buttons[0]['text'][$language]}}
                    </a>
                @endif
                @if (isset($how_it_works_fourth_section->buttons[1]))
                    <a href="{{$how_it_works_fourth_section->buttons[1]['url'][$language]}}">
                        <button class="secondary-btn">{{$how_it_works_fourth_section->buttons[1]['text'][$language]}}</button>
                    </a>
                @endif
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