@extends('front.layouts.master')

@section('seo_title', $global_other_page_items->page_about_seo_title)
@section('seo_meta_description', $global_other_page_items->page_about_seo_meta_description)

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-12">
                <div class="bg-image rounded-4 p-5 mb-5"
                    style="background-image: url({{ asset('uploads/about-sanda-banner.jpeg') }})">
                    <div class="w-80 text-center" > 
                        <img class="mb-3" style="height: 120px" src="assets/images/log.png" alt="" />
                        <h3 class="fw-bold text-white">{{ translateField($other_page_items->page_about_title) }}</h3>
                        <p class="text-light mb-0">{{ translateField($other_page_items->page_about_service_heading) }}</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="text-center text-secondary">
                    {!! translateField($welcome_one_items->text) !!}
                </div>
            </div>
        </div>
    </div>


    
    <div class="container py-4">
        <div class="row">
            <div class="col-lg-8"><img class="img-fluid rounded-4 mb-3" src="assets/images/vision.png" alt="" />
                <h4 class="mb-3 fw-bold">{{ translateField($other_page_items->page_about_welcome_status) }}</h4>
                <p>{{ translateField($other_page_items->page_about_service_how_many) }}</p>
            </div>
            <div class="col-lg-4">
                <h4 class="mb-3 fw-bold">{{ translateField($other_page_items->page_about_service_status) }}</h4>
                <p class="mb-3">{{ translateField($other_page_items->page_about_team_members_status) }}</p>
                <img class="img-fluid rounded-4 mb-3" src="{{ url('assets/images/message.jpeg') }}" alt="" />
            </div>
        </div>
    </div>

    <section class="py-5 why-us" style="background-image: url(assets/images/bg.png)">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-12">
                    <h2 class="my-3 fw-bold text-white text-center">
                        {{ translateField($other_page_items->page_about_service_subheading) }}</h2>
                </div>
                <div class="col-lg-12">
                    <div class="text-center text-white">
                        <p>{{ translateField($other_page_items->page_about_service_text) }}</p>
                    </div>
                </div>
            </div>
            <div class="row pb-3">
                <div class="col-lg-5">
                    <div class="text-light">
                        <h5 class="mb-2">
                            {{ translateField($global_other_page_items->page_about_team_members_subheading) }}</h5>
                        <h1 class="mb-2 lh-base">{!! str_replace(
                            ['<p>', '</p>'],
                            ['', ''],
                            clean(nl2br(translateField($global_other_page_items->page_about_team_members_heading))),
                        ) !!}</h1>
                        <h5 class="fw-normal lh-base">
                            {{ translateField($other_page_items->page_about_team_members_how_many) }}</h5>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="d-flex flex-wrap gap-0">
                        
                        <div class="bg-image rounded-4 about-sandah-image-about-bg"
                            style="background-image: url({{ asset('uploads/about-sanda-banner.jpeg') }})">
                            <div class="w-80 text-center" style="visibility:hidden;" > 
                                <img class="mb-3" style="height: 120px" src="assets/images/log.png" alt="" />
                                <h3 class="fw-bold text-white">{{ translateField($other_page_items->page_about_title) }}</h3>
                                <p class="text-light mb-0">{{ translateField($other_page_items->page_about_service_heading) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Parteners --}}
    <section class="py-4">
        <div class="container p-4 rounded-4 finantional-bg" style="background-image: url(assets/images/parteners-bg.png)">
            <div class="row position-relative">
                <div class="col-lg-3">
                    <h4 class="partner-title mb-0 fw-bold text-white py-3 px-5 d-inline-block">المساهمين</h4>
                </div>
                <div class="col-lg-9">
                    <div class="partener-slider owl-carousel">
                        @foreach ($clients as $item)
                            <div class="item-slide p-3">
                                <div class="bg-white text-center py-4 px-3 shadow rounded-4"> <img
                                        class="d-inline-block w-75" src="{{ asset('uploads/' . $item->photo) }}"
                                        alt="" />
                                    {{-- <p class="small fw-bold mb-0">تعد شركه سند من أفضل المساهمين و الداعمين لشركه سندة</p> --}}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="mb-5 fw-bold text-dark text-center">
                        @if( session('sess_lang_name') == "English" ) Performance Indicators @else مؤشرات الأداء @endif
                    </h2>
                </div>

                <section class="counter-section">
                    <div class="counter-box">
                        <img class="counter-img" src="{{ asset('uploads/+٦٠٠ فريق عمل .PNG') }}" />
                        <div class="counter-number" data-target="600">0</div>
                        <div class="counter-text">
                            @if( session('sess_lang_name') == "English" ) Team Members @else فريق عمل @endif
                        </div>
                    </div>
                    <div class="counter-box">
                        <img class="counter-img" src="{{ asset('uploads/+٢٠ ألف عميل تم منحهم قروض.PNG') }}" />
                        <div class="counter-number" data-target="20000">0</div>
                        <div class="counter-text">
                            @if( session('sess_lang_name') == "English" )  Clients Granted Loans @else  عميل تم منحهم قروض  @endif
                        </div>
                    </div>
                    <div class="counter-box">
                        <img class="counter-img" src="{{ asset('uploads/+٤٥ فرع على مستوى الجمهورية .PNG') }}" />
                        <div class="counter-number counter-number-noplus" data-target="46">0</div>
                        <div class="counter-text">
                            @if( session('sess_lang_name') == "English" ) Branches Nationwide @else فرع على مستوى الجمهورية @endif
                        </div>
                    </div>
                    <div class="counter-box">
                        <img class="counter-img" src="{{ asset('uploads/+٨٥٠ مليون جنية قروض مصدرة .PNG') }}" />
                        <div class="counter-number" data-target="1800000000">0</div>
                        <div class="counter-text">
                            @if( session('sess_lang_name') == "English" ) EGP in Issued Loans @else جنية قروض مصدرة @endif
                        </div>
                    </div>
                    <div class="counter-box">
                        <img class="counter-img" src="{{ asset('uploads/من العملاء من الإناث .PNG') }}" />
                        <div class="counter-view-number counter-number-noplus">48%</div>
                        <div class="counter-text">
                            @if( session('sess_lang_name') == "English" ) of Clients are Female @else من العملاء من الإناث @endif 
                        </div>
                    </div>
                </section>
            </div>
        </div>
    </section>

@endsection
