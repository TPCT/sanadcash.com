<li class="mobile-only">
    @foreach(config('app.locales') as $locale => $locale_language)
        @continue($language == $locale)
            <a
                    href="{{route($route, array_merge(request()->route()->parameters(), ['locale' => $locale], request()->query()))}}"
            >
                <img src="{{asset(config('app.locales_images.' . $locale))}}" alt="{{config('app.locales.' . $language)}}" srcset=""
                />
                {{$locale_language}}
            </a>
    @endforeach
</li>