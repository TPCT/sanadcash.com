@extends('layouts.main')

@section('title', $product->title)
@section('id', 'Products')

@section('content')
    <x-layout.header-image title="" :model="$product"></x-layout.header-image>
    <section>
        <div class="container section-Topic-container mt-5 card-managment-module">
            <h2>{{$product->second_title}}</h2>
            {!! $product->description !!}
        </div>
    </section>
    <section class="Products-main-section">
        @foreach($product->features as $feature)
            <section>
                <div class="container Products-container">
                    <img src="{{asset('/storage/' . $feature->media)}}" alt="">
                    <div>
                        <h2>{{$feature->title}}</h2>
                        {!! $feature->description !!}
                        @if ($feature->children->count())
                            <a href="{{route('products.features.show', ['product' => $product, 'feature' => $feature])}}">
                                <button class="main-btn">
                                    @lang('site.Read more')
                                </button>
                            </a>
                        @endif
                    </div>
                </div>
            </section>
        @endforeach
    </section>

    @if($bottom_section)
        <section class="Product-last-section">
            <div class=" Product-last-section-container">
                <div>
                    <h2>{{$bottom_section->title}} <span class="slogan">{{$bottom_section->second_title}}</span></h2>
                    @if ($bottom_section->buttons)
                        <a href="{{$bottom_section->buttons[0]['url'][$language]}}">
                            <button class="main-btn">{{$bottom_section->buttons[0]['text'][$language]}}</button>
                        </a>
                    @endif
                </div>
                <img src="{{asset('/storage/' . $bottom_section->media)}}" alt="">
            </div>
        </section>
    @endif
@endsection