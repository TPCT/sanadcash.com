<meta http-equiv="content-language" content="{{$language}}">
<meta http-equiv="Content-Type" content="text/html" charset=utf-8"/>

<meta name="viewport" content="width=device-width, initial-scale=1.0">

@php
    $path = request()->segments();
    unset($path[0]);
    $path = implode('/', $path);
@endphp

@foreach(config('app.locales') as $locale => $lang)
    @php
        $url = trim(config('app.url'), "/") . "/{$locale}/" . trim($path, "/");
    @endphp
    @if ($locale == config('app.locale'))
        <link rel="canonical" href="{{$url}}"/>
    @endif
    <link rel="alternate" href="{{$url}}" hreflang="{{$locale}}"/>
@endforeach

@if ($model?->keywords)
    <meta name="keywords" content="{{implode(', ', $model->keywords)}}" />
@endif

@if ($model?->author)
    <meta name="author" content="{{$model->author ?: app(\App\Settings\General::class)->site_title[$language]}}" />
    <meta name="publisher" content="{{$model->author ?: app(\App\Settings\General::class)->site_title[$language]}}" />
    <meta name="copyright" content="{{app(\App\Settings\General::class)->site_title[$language]}}" />
@endif

@if ($model?->title)
    <meta property="og:title" content="{{$model->title}}" />
@endif

@if ($model?->description)
    <meta name="description" content="{{$model->description}}">
    <meta name="twitter:description" content="{{$model->description}}">
@else
    <meta name="description" content="{{app(\App\Settings\General::class)->site_description[$language]}}"/>
    <meta name="twitter:description" content="{{app(\App\Settings\General::class)->site_description[$language]}}"/>
@endif

@if ($model?->image)
    <meta property="og:image" content="{{asset('/storage/' . $model->media['data.seo.image.' . $language])}}" />
    <meta name="twitter:image" content="{{asset('/storage/' . $model->media['data.seo.image.' . $language])}}" />
@endif

@if ($model?->robots)
    <meta name="robots" content="{{implode(', ', $model->robots)}}" />
@endif
