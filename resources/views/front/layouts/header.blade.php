@if( session('sess_lang_name') == "English" )
<style>
    .navbar-collapse ul {
        width: 100%;
    }
    .navbar-collapse ul > li > a {
        text-align: right;
    }
    .navbar-collapse .main-menu .nav-link.active::after {
        background-color: #4DC0E3;
        width: 100px;
        left: 0;
        right: initial;
        transform: translateX(0);
    }
</style>
@endif
<header class="pt-3 pb-2 bg-primary-dark after:wave">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-2 col-3">
                <div>
                    <a href="{{ route('home') }}">
                        <img style="width: 85px" src="{{ url('assets/images/log.png') }}" alt="" />
                    </a>
                </div>
            </div>
            {{-- <div class="collapse navbar-collapse" id="navbarSupportedContent"> --}}
            <div class="col-lg-7 d-none d-lg-inline-block">
                <nav class="navbar navbar-expand-sm">
                    @foreach ($global_menu as $item)
                        @php
                            $menu_arr[$item->name] = $item->status;
                        @endphp
                    @endforeach

                    <ul class="main-menu navbar-nav gap-2 me-auto mb-lg-0">
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" aria-current="page"
                                href="{{ url('/') }}">
                                @if( session('sess_lang_name') == "English" ) Home @else الرئيسية  @endif
                                </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('portfolios') ? 'active' : '' }}"
                                href="{{ route('portfolios') }}">
                                @if( session('sess_lang_name') == "English" ) Financing Programs @else برامج التمويل  @endif
                                </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('services') ? 'active' : '' }}"
                                href="{{ route('services') }}">
                                @if( session('sess_lang_name') == "English" ) Success Stories @else قصص النجاح  @endif
                            </a>
                        </li>
                        @if ($menu_arr['Blog'] == 'Show')
                            <li class="nav-item ">
                                <a class="nav-link {{ Request::is('blog') ? 'active' : '' }}"
                                    href="{{ route('blog') }}">
                                    @if( session('sess_lang_name') == "English" ) Sandah News @else اخبار سندة  @endif
                                </a>
                            </li>
                        @endif
                        <li class="nav-item"><a class="nav-link {{ Request::is('branches') ? 'active' : '' }}"
                                href="{{ route('branches') }}">{{ __('Our branches') }}</a></li>
                        @if ($menu_arr['About'] == 'Show')
                            <li class="nav-item ">
                                <a class="nav-link {{ Request::is('about') ? 'active' : '' }}"
                                    href="{{ route('about') }}">
                                    @if( session('sess_lang_name') == "English" ) About Sandah @else عن سندة  @endif
                                </a>
                            </li>
                        @endif
                        <li class="nav-item">
                            <a class="nav-link {{ Request::is('job') ? 'active' : '' }}"
                                href="{{ route('job') }}">
                                @if( session('sess_lang_name') == "English" ) Sandah Jobs @else وظائف سندة  @endif
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
            {{-- </div> --}}

            @php
                $total_lang = \App\Models\Language::count();
            @endphp
            <div class="col-lg-3 col-9">
                <div class="d-flex justify-content-end gap-3">
                    <a class="btn btn-sm px-3 py-2 btn-primary rounded-4 founding-request-btn-header d-lg-inline-block"
                        href="{{ route('financing') }}">
                        @if( session('sess_lang_name') == "English" ) Funding Request @else  طلب تمويل  @endif
                    </a>

                    <form action="{{ route('language_switch') }}" method="post">
                        @csrf
                        <select name="code" class="form-control" onchange="this.form.submit()">
                            @foreach ($global_languages as $global_language)
                                <option value="{{ $global_language->code }}"
                                    @if ($global_language->name == session('sess_lang_name')) selected @endif>{{ $global_language->name }}
                                </option>
                            @endforeach
                        </select>
                    </form>

                    <button class="navbar-toggler text-white d-inline-block d-md-none" type="button"
                        data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
                        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                        <i class="fa-solid fa-bars"></i>
                    </button>
                </div>
            </div>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <div class="col-lg-7">
                    <nav class="navbar navbar-expand-sm">
                        @foreach ($global_menu as $item)
                            @php
                                $menu_arr[$item->name] = $item->status;
                            @endphp
                        @endforeach

                        <ul class="main-menu navbar-nav gap-2 me-auto mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" aria-current="page"
                                    href="{{ url('/') }}">
                                    @if( session('sess_lang_name') == "English" ) Home @else الرئيسية  @endif
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('portfolios') ? 'active' : '' }}"
                                    href="{{ route('portfolios') }}">
                                    @if( session('sess_lang_name') == "English" ) Financing Programs @else برامج التمويل  @endif
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('services') ? 'active' : '' }}"
                                    href="{{ route('services') }}">
                                    @if( session('sess_lang_name') == "English" ) Success Stories @else قصص النجاح  @endif
                                </a>
                            </li>
                            @if ($menu_arr['Blog'] == 'Show')
                                <li class="nav-item ">
                                    <a class="nav-link {{ Request::is('blog') ? 'active' : '' }}"
                                        href="{{ route('blog') }}">
                                        @if( session('sess_lang_name') == "English" ) Sandah News @else اخبار سندة  @endif
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item"><a class="nav-link {{ Request::is('branches') ? 'active' : '' }}"
                                    href="{{ route('branches') }}">
                                @if( session('sess_lang_name') == "English" ) Our Branches @else فروعنا  @endif
                            </a></li>
                            @if ($menu_arr['About'] == 'Show')
                                <li class="nav-item ">
                                    <a class="nav-link {{ Request::is('about') ? 'active' : '' }}"
                                        href="{{ route('about') }}"> 
                                        @if( session('sess_lang_name') == "English" ) About Sandah @else عن سندة  @endif
                                    </a>
                                </li>
                            @endif
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('job') ? 'active' : '' }}"
                                    href="{{ route('job') }}">
                                    @if( session('sess_lang_name') == "English" ) Sandah Jobs @else وظائف سندة  @endif
                                </a>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>
</header>
