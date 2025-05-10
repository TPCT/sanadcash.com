<html lang="{{app()->getLocale()}}">
<head>
    <title>
        @if (app(\App\Settings\General::class)->site_title)
            @hasSection('title')
                @yield('title') -
            @endif
            {{app(\App\Settings\General::class)->site_title[app()->getLocale()]}}
        @endif
    </title>

    <link rel="icon" type="image/x-icon" href="{{asset('/storage/' . app(\App\Settings\Site::class)->fav_icon)}}"/>

    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Security-Policy" content="upgrade-insecure-requests" />
    <x-layout.seo></x-layout.seo>

    <link
        href="{{asset('/minify/css/bootstrap/bootstrap.min.css')}}"
        type="text/css"
        rel="stylesheet"
    />
    <link
        rel="stylesheet"
        type="text/css"
        href="{{asset('/minify/js/slick-1.8.1/slick/slick.css')}}"
    />
    <link rel="stylesheet" href="{{asset('/minify/js/slick-1.8.1/slick/slick-theme.css')}}" />
    <link rel="stylesheet" href="{{asset('/minify/css/intlTelInput.css')}}" />
    <link rel="stylesheet" href="{{asset('/minify/css/animate.css')}}" />

    <link href="{{asset('/minify/css/menu.css')}}" rel="stylesheet" />
    <link href="{{asset('/minify/css/regular.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('/minify/css/solid.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('/minify/css/brands.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('/minify/css/fontawesome.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('/minify/css/styles.css')}}" rel="stylesheet" type="text/css" />
    <link href="{{asset('/minify/css/arabic-styles.css')}}" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="{{asset('/minify/css/custom.css')}}" />
    <link rel="stylesheet" href="{{asset('/minify/css/accessibility-tools.css')}}"/>
    @stack('style')

    <script src="{{asset('/minify/js/wow.js')}}"></script>
    <script>
        new WOW().init();
    </script>
    @cookieconsentscripts
</head>

<body class="{{app()->getLocale() == "ar" ? "arabic-version" : ""}}">
    <x-layout.header></x-layout.header>
    <main id="@yield('id')" class="@yield('class')">
        <span id="readspeakerDiv">
            @yield('content')
        </span>
        @cookieconsentview
    </main>
    <x-layout.footer></x-layout.footer>

    <script type="text/javascript" src="{{asset('/minify/js/jquery-3.7.1.js')}}"></script>
    <script src="{{asset('/minify/js/bootstrap.bundle.min.js')}}"></script>
    <script
        type="text/javascript"
        src="{{asset('/minify/js/slick-1.8.1/slick/slick.min.js')}}"
    ></script>

    <script src="{{asset('/minify/js/menu.js')}}"></script>
    <script src="{{asset('/minify/js/intlTelInput.min.js')}}"></script>
    <script src="{{asset('/minify/js/main.js')}}"></script>
    <script src="{{asset('/minify/js/accessibility-tools.js')}}"></script>

    <script>

        function readCookie() {
            const _docCookies = document.cookie.split(';');
            let _user = null;
            if (_docCookies.length > 0) {
                _user = _docCookies.find((n) => n.indexOf('hsd_user') > -1)?.split("=")[1];
            }
            return _user;
        }

        $(function(){
            const user = readCookie();
            const login_btn = $(".nav-btns-box .secondary-btn")
            const join_us_btn = $(".nav-btns-box   .main-btn");
            if (user){
                login_btn.html(user);
                join_us_btn.remove();
            }
        })
    </script>

    {!! NoCaptcha::renderJs() !!}

    @stack('script')
</body>
</html>
