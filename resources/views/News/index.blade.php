@extends('layouts.main')

@section('title', __('site.Blogs & News'))
@section('id', 'Blogs-News')

@section('content')
    <x-layout.header-image title="{{__('site.Blogs & News')}}"></x-layout.header-image>
    @if ($blogs->count())
        <section class="BlogsNews-1st-section" id="blog-items-section">
            <div class="container section-Topic-container">
                <h2>@lang('site.BLOGS_TITLE')</h2>
                <p>@lang('site.BLOGS_DESCRIPTION')</p>
            </div>
            <div class="container Blogs-Cards">
                @foreach($blogs as $blog)
                    <div class="Blogs-card">
                        <img class="blogs-card-main-img" src="{{asset('/storage/' . $blog->media)}}" alt="">
{{--                        <div class="Blog-date">--}}
{{--                            <img src="{{asset('/images/icons/time 1.png')}}" alt="">--}}
{{--                            <p>{{$blog->publishedAt()}}</p>--}}
{{--                        </div>--}}
                        <h2>{{$blog->title}}</h2>
                        {!! $blog->description !!}
                        <a href="{{route('news.show', ['news' => $blog])}}">@lang('site.Read more') <img class="readmore-arrow" src="{{asset('/images/icons/arrow-right.png')}}" alt=""></a>
                    </div>
                @endforeach
            </div>
        </section>
        <div class="container d-flex justify-content-center mb-5">
            <button id="blogs-view-all" class="main-btn mt-5">@lang('site.View all')</button>
        </div>
    @endif

    @if ($insights->count())
        <section class=" BlogsNews-2nd-section p-5" id="insight-items-section">
            <div class="container section-Topic-container text-center">
                <span>@lang('site.Insights')</span>
                <h2>@lang('site.INSIGHTS_SECOND_TITLE')</h2>
                <p>@lang('site.INSIGHTS_DESCRIPTION')</p>
            </div>
            <div class="container Blogs-Cards four-Blogs-cards">
                @foreach($insights as $insight)
                    <div class="Blogs-card four-Blogs-card">
                        <img class="blogs-card-main-img" src="{{asset('/storage/' . $insight->media)}}" alt="">
{{--                        <div class="Blog-date">--}}
{{--                            <img src="./images/icons/time 1.png" alt="">--}}
{{--                            <p>{{$insight->publishedAt()}}</p>--}}
{{--                        </div>--}}
                        <h2>{{$insight->title}}</h2>
                        {!! $insight->description !!}
                        <a href="{{route('news.show', ['news' => $insight])}}">@lang('site.Read more') <img class="readmore-arrow" src="{{asset('/images/icons/arrow-right.png')}}" alt=""></a>
                    </div>
                @endforeach
            </div>
        </section>
        <div class="container d-flex justify-content-center mb-5">
            <button id="insights-view-all" class="main-btn mt-5">@lang('site.View all')</button>
        </div>
    @endif

@endsection

@push('script')
    <script>
        $(function(){
            $("#blogs-view-all").on('click', function(){
                $("#blog-items-section").load('{{route('news.index')}}?view_all_blogs=1 #blog-items-section')
                $(this).hide();
            })

            $("#insights-view-all").on('click', function(){
                $("#insight-items-section").load('{{route('news.index')}}?view_all_insights=1 #insight-items-section')
                $(this).hide();
            })
        })
    </script>
{{--    <script>--}}
{{--        $(function(){--}}
{{--            $("#search-form").on('submit', function(e){--}}
{{--                e.preventDefault();--}}
{{--                $("#items-section").load('{{route('news.index')}}' + "?" + $(this).serialize() + " " + "#items-section");--}}
{{--            })--}}

{{--            $(".nav-link").on('click', function(){--}}
{{--                $('.nav-link').removeClass('active');--}}
{{--                $(this).addClass('active');--}}
{{--                $("#category_id").val($(this).data('category_id'))--}}
{{--                $("#search-form").submit();--}}
{{--            })--}}
{{--        })--}}
{{--    </script>--}}
@endpush
