@extends('layouts.main')

@section('title', $product->title)
@section('id', 'Products')

@section('content')
    <x-layout.header-image title="{{$feature->title}}"></x-layout.header-image>
    <section>
        <div class="container section-Topic-container my-5">
            <h2>{{$feature->title}}</h2>
            {!! $feature->description !!}
        </div>
    </section>
    <section class="Products-main-section">
        @foreach($feature->children as $feature)
            <section>
                <div class="container Products-container">
                    <img src="{{asset('/storage/' . $feature->media)}}" alt="">
                    <div>
                        <h2>{{$feature->title}}</h2>
                        {!! $feature->description !!}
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