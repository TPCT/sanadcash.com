<nav class="header-panel-btm">
    <div class="row">
        <div class="hewader-panel-main">
            <div
                    class="header-logo container d-flex flex-column justify-content-between flex-sm-row align-items-start align-items-lg-center"
            >
                <div class="header-menu container d-flex px-0">
                    <a href="{{route('site.index')}}">
                        <img
                                class="nav-logo"
                                src="{{asset('/storage/' . app(\App\Settings\Site::class)->logo[$language])}}"
                        />
                    </a>
                    <nav id="cssmenu" class="head_btm_menu">
                        <ul class=" ">
                            @foreach($menu?->links ?? [] as $link_id => $link)
                                @continue(isset($link['inactive']) && $link['inactive'])
                                <li>
                                    @if (isset($link['children']) && count($link['children']))
                                        <a href="{{$link['link'][$language]}}" class="{{\App\Helpers\Utilities::getActiveLink($link)}}">
                                            <i class="fa-solid fa-chevron-down"></i>
                                            {{$link['title'][$language]}}
                                        </a>
                                        <ul>
                                            @foreach($link['children'] as $child)
                                                @continue(!isset($child['link'], $child['title']))
                                                @continue(isset($child['inactive']) && $child['inactive'])
                                                @if (isset($child['children']) && count($child['children']))
                                                    <li class="grandson-menu">
                                                        <a href="{{$child['link'][$language]}}" >
                                                            <i class="fa-solid fa-chevron-right"></i>
                                                            {{$child['title'][$language]}}
                                                        </a>
                                                        <ul class="grandson">
                                                            @foreach($child['children'] as $subChild)
                                                                @continue(!isset($subChild['link'], $subChild['title']))
                                                                @continue(isset($subChild['inactive']) && $subChild['inactive'])
                                                                <li>
                                                                    <a href="{{$subChild['link'][$language]}}" >
                                                                        {{$subChild['title'][$language]}}
                                                                    </a>
                                                                </li>
                                                            @endforeach
                                                        </ul>
                                                    </li>
                                                @else
                                                    <li>
                                                        <a href="{{$child['link'][$language]}}">{{$child['title'][$language]}}</a>
                                                    </li>
                                                @endif
                                            @endforeach
                                        </ul>
                                    @else
                                        <a class="{{\App\Helpers\Utilities::getActiveLink($link)}}" href="{{$link['link'][$language]}}">{{$link['title'][$language]}}</a>
                                    @endif
                                </li>
                            @endforeach

                            <x-layout.mobile-language-switcher></x-layout.mobile-language-switcher>
                        </ul>
                    </nav>
                </div>
                <div class="nav-btns-box">
                    @foreach($menu->buttons ?? [] as $button_id => $button)
                        <a href="{{$button['link'][$language]}}">
                            <button class="{{$button['type']}}">{{$button['title'][$language]}}</button>
                        </a>
                    @endforeach
                </div>
                <x-layout.language-switcher></x-layout.language-switcher>
            </div>
        </div>
    </div>
</nav>