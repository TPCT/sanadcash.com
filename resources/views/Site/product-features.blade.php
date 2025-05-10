@extends('layouts.main')

@section('title', __("site.Product Features"))
@section('id', 'ProductFeatuers')

@section('content')
    <x-layout.header-image title="{{__('site.Product Features')}}"></x-layout.header-image>
    <div class="container section-Topic-container my-5">
        <h2>@lang('site.PRODUCT_FEATURES_TITLE')</h2>
        <p>@lang('site.PRODUCT_FEATURES_DESCRIPTION')</p>
    </div>
    <section>
        @if($product_features_first_section)
            <div class="container ProductFeatuers-container" id="product-features-section-{{$product_features_first_section->id}}">
                <div class="ProductFeatuers-content">
                    <h2>{{$product_features_first_section->title}}</h2>
                    {!! $product_features_first_section->description !!}
                    <div class="accordion accordion-flush" id="accordionFlushExample-{{$product_features_first_section->id}}">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingOne-{{$product_features_first_section->id}}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseOne-{{$product_features_first_section->id}}" aria-expanded="false"
                                        aria-controls="flush-collapseOne-{{$product_features_first_section->id}}">
                                    @lang('site.Features')
                                </button>
                            </h2>
                            <div id="flush-collapseOne-{{$product_features_first_section->id}}" class="accordion-collapse collapse"
                                 aria-labelledby="flush-headingOne-{{$product_features_first_section->id}}" data-bs-parent="#accordionFlushExample-{{$product_features_first_section->id}}">
                                <div class="accordion-body">
                                    @foreach($product_features_first_section->features as $feature)
                                        <div>
                                            <img src="{{asset('/images/icons/checked 3.png')}}" alt="">
                                            <p>{{$feature['title'][$language]}}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ProductFeatuers-main-img">
                    <img src="{{asset('/storage/' . $product_features_first_section->media)}}" alt="">
                </div>
            </div>
        @endif

        @if($product_features_second_section)
                <div class="container ProductFeatuers-container" id="product-features-section-{{$product_features_second_section->id}}">
                <div class="ProductFeatuers-content">
                    <h2>{{$product_features_second_section->title}}</h2>
                    {!! $product_features_second_section->description !!}
                    <div class="accordion accordion-flush" id="accordionFlushExample-{{$product_features_second_section->id}}">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingOne-{{$product_features_second_section->id}}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseOne-{{$product_features_second_section->id}}" aria-expanded="false"
                                        aria-controls="flush-collapseOne-{{$product_features_second_section->id}}">
                                    @lang('site.Features')
                                </button>
                            </h2>
                            <div id="flush-collapseOne-{{$product_features_second_section->id}}" class="accordion-collapse collapse"
                                 aria-labelledby="flush-headingOne-{{$product_features_second_section->id}}" data-bs-parent="#accordionFlushExample-{{$product_features_second_section->id}}">
                                <div class="accordion-body">
                                    @foreach($product_features_second_section->features as $feature)
                                        <div>
                                            <img src="{{asset('/images/icons/checked 3.png')}}" alt="">
                                            <p>{{$feature['title'][$language]}}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ProductFeatuers-main-img">
                    <img src="{{asset('/storage/' . $product_features_second_section->media)}}" alt="">
                </div>
            </div>
        @endif

        @if($product_features_third_section)
                <div class="container ProductFeatuers-container" id="product-features-section-{{$product_features_third_section->id}}">
                <div class="ProductFeatuers-content">
                    <h2>{{$product_features_third_section->title}}</h2>
                    {!! $product_features_third_section->description !!}
                    <div class="accordion accordion-flush" id="accordionFlushExample-{{$product_features_third_section->id}}">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingOne-{{$product_features_third_section->id}}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseOne-{{$product_features_third_section->id}}" aria-expanded="false"
                                        aria-controls="flush-collapseOne-{{$product_features_third_section->id}}">
                                    @lang('site.Features')
                                </button>
                            </h2>
                            <div id="flush-collapseOne-{{$product_features_third_section->id}}" class="accordion-collapse collapse"
                                 aria-labelledby="flush-headingOne-{{$product_features_third_section->id}}" data-bs-parent="#accordionFlushExample-{{$product_features_third_section->id}}">
                                <div class="accordion-body">
                                    @foreach($product_features_third_section->features as $feature)
                                        <div>
                                            <img src="{{asset('/images/icons/checked 3.png')}}" alt="">
                                            <p>{{$feature['title'][$language]}}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ProductFeatuers-main-img">
                    <img src="{{asset('/storage/' . $product_features_third_section->media)}}" alt="">
                </div>
            </div>
        @endif

        @if($product_features_fourth_section)
                <div class="container ProductFeatuers-container" id="product-features-section-{{$product_features_fourth_section->id}}">
                <div class="ProductFeatuers-content">
                    <h2>{{$product_features_fourth_section->title}}</h2>
                    {!! $product_features_fourth_section->description !!}
                    <div class="accordion accordion-flush" id="accordionFlushExample-{{$product_features_fourth_section->id}}">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingOne-{{$product_features_fourth_section->id}}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseOne-{{$product_features_fourth_section->id}}" aria-expanded="false"
                                        aria-controls="flush-collapseOne-{{$product_features_fourth_section->id}}">
                                    @lang('site.Features')
                                </button>
                            </h2>
                            <div id="flush-collapseOne-{{$product_features_fourth_section->id}}" class="accordion-collapse collapse"
                                 aria-labelledby="flush-headingOne-{{$product_features_fourth_section->id}}" data-bs-parent="#accordionFlushExample-{{$product_features_fourth_section->id}}">
                                <div class="accordion-body">
                                    @foreach($product_features_fourth_section->features as $feature)
                                        <div>
                                            <img src="{{asset('/images/icons/checked 3.png')}}" alt="">
                                            <p>{{$feature['title'][$language]}}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ProductFeatuers-main-img">
                    <img src="{{asset('/storage/' . $product_features_fourth_section->media)}}" alt="">
                </div>
            </div>
        @endif

        @if($product_features_fifth_section)
                <div class="container ProductFeatuers-container" id="product-features-section-{{$product_features_fifth_section->id}}">
                <div class="ProductFeatuers-content">
                    <h2>{{$product_features_fifth_section->title}}</h2>
                    {!! $product_features_fifth_section->description !!}
                    <div class="accordion accordion-flush" id="accordionFlushExample-{{$product_features_fifth_section->id}}">
                        <div class="accordion-item">
                            <h2 class="accordion-header" id="flush-headingOne-{{$product_features_fifth_section->id}}">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#flush-collapseOne-{{$product_features_fifth_section->id}}" aria-expanded="false"
                                        aria-controls="flush-collapseOne-{{$product_features_fifth_section->id}}">
                                    @lang('site.Features')
                                </button>
                            </h2>
                            <div id="flush-collapseOne-{{$product_features_fifth_section->id}}" class="accordion-collapse collapse"
                                 aria-labelledby="flush-headingOne-{{$product_features_fifth_section->id}}" data-bs-parent="#accordionFlushExample-{{$product_features_fifth_section->id}}">
                                <div class="accordion-body">
                                    @foreach($product_features_fifth_section->features as $feature)
                                        <div>
                                            <img src="{{asset('/images/icons/checked 3.png')}}" alt="">
                                            <p>{{$feature['title'][$language]}}</p>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="ProductFeatuers-main-img">
                    <img src="{{asset('/storage/' . $product_features_fifth_section->media)}}" alt="">
                </div>
            </div>
        @endif
    </section>
@endsection