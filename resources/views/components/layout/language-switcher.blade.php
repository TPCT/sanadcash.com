<div class="desktop-only">
    @foreach(config('app.locales') as $locale => $locale_language)
        @continue($language == $locale)
        <a
                class=""
                href="{{route($route, array_merge(request()->route()->parameters(), ['locale' => $locale], request()->query()))}}"
        >
            <img src="{{asset(config('app.locales_images.' . $locale))}}" alt="{{config('app.locales.' . $language)}}" srcset=""/>
            <span>{{$locale_language}}</span>
        </a>
    @endforeach
</div>