<footer class="footer-container">
    <div class="container footer-section">
        <div class="footer-item mobile-show">
            <div
                    class="d-flex align-items-center justify-content-between footer-item-header"
            >
                <img
                        src="{{asset('/storage/' . app(\App\Settings\Site::class)->footer_logo[$language])}}"
                        alt=""
                />
            </div>
            <ul id="about">
                <p>
                    {!! app(\App\Settings\Site::class)->footer_about_text[$language] !!}
                </p>
            </ul>
            <div class="footer-social-box">
                @if (app(\App\Settings\Site::class)->facebook_link)
                    <a href="{{app(\App\Settings\Site::class)->facebook_link}}"
                    >
                        <img
                                src="{{asset('/images/Nav-Footer/Frame 1261152608.png')}}"
                                alt=""
                                srcset=""
                        />
                    </a>
                @endif

                @if (app(\App\Settings\Site::class)->twitter_link)
                    <a href="{{app(\App\Settings\Site::class)->twitter_link}}"
                    >
                        <img
                                src="{{asset('/images/Nav-Footer/Frame 1261152609.png')}}"
                                alt=""
                                srcset=""
                        />
                    </a>
                @endif

                @if(app(\App\Settings\Site::class)->linkedin_link)
                    <a href="{{app(\App\Settings\Site::class)->linkedin_link}}"
                    >
                        <img
                                src="{{asset('/images/Nav-Footer/Frame 1261152611.png')}}"
                                alt=""
                                srcset=""
                        />
                    </a>
                @endif
            </div>
        </div>
        @foreach($menu->links ?? [] as $link_id => $link)
            <div class="footer-item">
                <div
                        class="d-flex align-items-center justify-content-between footer-item-header"
                >
                    <h4>{{$link['title'][$language]}}</h4>
                    <button
                            class="toggleButton mobile-responsive"
                            data-target="{{$link_id}}"
                    >
                        <i class="fa-solid fa-plus"></i>
                        <i class="fa-solid fa-minus"></i>
                    </button>
                </div>
                <ul id="{{$link_id}}">
                    @foreach($link['children'] as $child_id => $child)
                        <li><a href="{{$child['link'][$language]}}">{{$child['title'][$language]}}</a></li>
                    @endforeach
                </ul>
            </div>
        @endforeach
        <div class="footer-item subscibtion-footer-item">
            <div
                    class="d-flex align-items-center justify-content-between footer-item-header mobile-show"
            >
                <h4>@lang('site.Subscribe To Our Newsletter')</h4>
            </div>
            <ul id="about">
                <div class="subscribe-input">
                    <form action="">
                        <input
                                type="text"
                                class="form-control"
                                placeholder="@lang('site.Enter Your email')"
                        />
                        <button class="main-btn">@lang('site.Subscribe')</button>
                    </form>
                </div>
            </ul>
            <div
                    class="d-flex align-items-center justify-content-between footer-item-header mobile-show"
            >
                <h4>@lang('site.Get the app')</h4>
            </div>
            <ul id="about">
                <div class="footer-store-box">
                    @if (app(\App\Settings\Site::class)->app_store_link)
                        <a href="{{app(\App\Settings\Site::class)->app_store_link}}"
                        >
                            <img src="{{asset('/images/Nav-Footer/Badge-1.png')}}" alt="" srcset=""/>
                        </a>
                    @endif

                    @if (app(\App\Settings\Site::class)->play_store_link)
                            <a href="{{app(\App\Settings\Site::class)->play_store_link}}">
                                <img src="{{asset('/images/Nav-Footer/Badge.png')}}" alt="" />
                            </a>
                    @endif

                </div>
            </ul>
        </div>
    </div>
    <div class="copyrights-section">
        <div class="container d-flex justify-content-between">
            <p>
                &copy; @lang('site.2024 Developed by') <span id="dot-jo-link"><a href="https://dot.jo">@lang('site.dot jo')</a>.</span> @lang('site.All rights reserved').
            </p>
{{--            <div>--}}
{{--                <a href="{{app(\App\Settings\Site::class)->terms_and_conditions_link[$language]}}" class="terms-link" target="_self"> @lang('site.Terms and Conditions') </a>--}}
{{--                <span>|</span>--}}
{{--                <a href="{{app(\App\Settings\Site::class)->privacy_policy_link[$language]}}" class="terms-link" target="_self">@lang('site.Privacy Policy')</a>--}}
{{--            </div>--}}
        </div>
    </div>

    <x-accessibility></x-accessibility>

</footer>