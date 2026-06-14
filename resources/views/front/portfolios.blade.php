@extends('front.layouts.master')

@section('seo_title', __('Financing Programs'))
@section('seo_meta_description', $global_other_page_items->page_portfolios_seo_meta_description)

@section('content')
    <div class="container py-5">
        <div class="col-lg-12">
            <div class="bg-image rounded-4 p-5 mb-5" style="background-image: url('{{asset('uploads/portfolio-sanda-banner.jpeg')}}'); padding: 0 !important;">
                <div class="w-80 mb-5" style="position: relative;min-height: 300px;">
                    
                    <div class="home-slider-content-layer portfolios-slider-content-layer">
                        <div class="content" style="min-height: auto;">
                            <h3 class="fw-bold text-white">{{ translateField($other_page_items->page_team_members_title) }}</h3>
                            <p class="text-white">{{ translateField($other_page_items->page_team_members_seo_title) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row d-none">
            <div class="col-lg-7">
                <div class="d-flex flex-wrap gap-0">
                    @foreach ($portfolios as $index => $portfolio)
                        @if ($index <= 3)
                            <img class="shadow-sm financing-image" src="{{ asset('uploads/' . $portfolio->photo) }}"
                                alt="" />
                        @endif
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5">
                <div>
                    <h5 class="mb-2 text-secondary">{{ translateField($other_page_items->page_team_members_title) }}</h5>
                    <h1 class="mb-2 lh-base">{{ translateField($other_page_items->page_team_members_seo_title) }}</h1>
                    <h5 class="fw-normal lh-base">{{ translateField($other_page_items->page_team_members_seo_meta_description) }}</h5>
                </div>
            </div>
        </div>
    </div>

    <section class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h3 class="mb-4">
                        @if( session('sess_lang_name') == "English" ) Sandah Financing Programs @else برامج سندة التمويليه @endif    
                    </h3>
                </div>
            </div>
        </div>
        <div class="container">
            @foreach ($portfolios as $index => $portfolio)
                <div class="test-n row mb-5">
                    <div class="col-lg-4"><img class="object-fit h-100 p-3 shadow rounded-5 img-fluid"
                            src="{{ asset('uploads/' . $portfolio->photo) }}" alt="" /></div>
                    <div class="col-lg-8">
                        <div>
                            <h5 class="mb-2 text-secondary">{{ translateField($portfolio->date) }}</h5>
                            <h3 class="mb-2">{{ translateField($portfolio->name) }}</h3>
                            {!! translateField($portfolio->description) !!}
                        </div>
                        <div>
                            <a class="btn btn-sm px-3 py-2 btn-primary rounded-4" href="https://sandah.org/financing">
                                @if( session('sess_lang_name') == "English" ) Funding Request @else طلب تمويل @endif
                            </a>
                        </div>
                    </div>
                    <div class="col-lg-8">
                    </div>
                </div>
            @endforeach
        </div>
    </section>
@endsection
