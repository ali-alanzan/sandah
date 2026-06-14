<!DOCTYPE html>
<html @if (session('sess_lang_direction') == 'Right to Left (RTL)') dir="rtl" @endif lang="{{ session('sess_lang_code') }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('seo_title')</title>
    <meta name="description" content="@yield('seo_meta_description')">

    <link rel="shortcut icon" href="{{ asset('uploads/' . $global_setting->favicon) }}" type="image/x-icon">
    <link rel="icon" href="{{ asset('uploads/' . $global_setting->favicon) }}" type="image/x-icon">

    {{-- @include('front.layouts.styles') --}}

    @yield('dark_mode')

    @if ($global_setting->sticky_header == 'Hide')
        <style>
            .sticky-header.fixed-header {
                display: none;
            }
        </style>
    @endif

    @if ($global_setting->tawk_live_chat_status == 'Show')
        <style>
            .scroll-to-top {
                bottom: 50px !important;
            }
        </style>
    @endif

    @if ($global_setting->cookie_consent_status == 'Show')
        <script src="https://cdn.websitepolicies.io/lib/cookieconsent/1.0.3/cookieconsent.min.js" defer></script>
        <script>
            window.addEventListener("load", function() {
                window.wpcc.init({
                    "colors": {
                        "popup": {
                            "background": "#{{ $global_setting->cookie_consent_bg_color }}",
                            "text": "#{{ $global_setting->cookie_consent_text_color }}",
                            "border": "#b3d0e4"
                        },
                        "button": {
                            "background": "#{{ $global_setting->cookie_consent_button_bg_color }}",
                            "text": "#{{ $global_setting->cookie_consent_button_text_color }}"
                        }
                    },
                    "position": "bottom",
                    "padding": "large",
                    "margin": "none",
                    "content": {
                        "message": "{{ $global_setting->cookie_consent_message }}",
                        "button": "{{ $global_setting->cookie_consent_button_text }}"
                    }
                })
            });
        </script>
    @endif

    @if ($global_setting->google_analytic_status == 'Show')
        <!-- Global site tag (gtag.js) - Google Analytics -->
        <script async src="https://www.googletagmanager.com/gtag/js?id={{ $global_setting->google_analytic_id }}"></script>
        <script>
            window.dataLayer = window.dataLayer || [];

            function gtag() {
                dataLayer.push(arguments);
            }
            gtag('js', new Date());

            gtag('config', '{{ $global_setting->google_analytic_id }}');
        </script>
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@200;300;400;500;700;800;900&amp;display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.3/css/bootstrap.rtl.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}?v=1.0.1">
</head>

<body>

    @if ($global_setting->preloader == 'Show')
        <div class="preloader"></div>
    @endif

    @include('front.layouts.top')

    @include('front.layouts.header')

    @yield('content')


    @include('front.layouts.footer')

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0-alpha1/js/bootstrap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    <script src="{{ asset('assets/js/app.js') }}"></script>
</body>

</html>
