@extends('layouts.main')

@section('title', $news->title)
@section('id', 'Blogs-News-Inner')


@section('content')
    <x-layout.header-image title="{{$news->title}}" :model="$news"></x-layout.header-image>
    <section>
        <div class="container BlogsInner-container">
            <div>
                <div class="Blog-date">
                    <img src="{{asset('/images/icons/time 1.png')}}" alt="">
                    <p>{{$news->publishedAt()}}</p>
                </div>
                <h2>
                    {{$news->title}}
                </h2>
                {!! $news->content !!}
            </div>
            <img class="BlogsInner-mainImg" src="{{asset('/storage/' . $news->media)}}" alt="">
        </div>
    </section>

    @if ($latest_news->count())
        <section class=" BlogsNews-2nd-section ">
            <div class="container section-Topic-container text-center">

                <h2>@lang('site.LATEST_NEWS_TITLE')</h2>
                <p>@lang('site.LATEST_NEWS_BRIEF')</p>
            </div>
            <div class="container Blogs-Cards four-Blogs-cards">
                @foreach($latest_news as $item)
                    <div class="Blogs-card four-Blogs-card">
                        <img class="blogs-card-main-img" src="{{asset('/storage/' . $item->media)}}" alt="">
                        <div class="Blog-date">
                            <img src="{{asset('/images/icons/time 1.png')}}" alt="">
                            <p>{{$item->publishedAt()}}</p>
                        </div>
                        <h2>{{$item->title}}</h2>
                        {!! $item->description !!}
                        <a href="{{route('news.show', ['news' => $item])}}">@lang('site.Read more') <img class="readmore-arrow" src="{{asset('/images/icons/arrow-right.png')}}" alt=""></a>
                    </div>
                @endforeach
            </div>

        </section>
    @endif
@endsection
