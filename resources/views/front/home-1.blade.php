@extends('front.layouts.master')

@section('seo_title', $global_setting->home_seo_title)
@section('seo_meta_description', $global_setting->home_seo_meta_description)

@section('content')

    <!-- Slider Section -->
    @if( $sliders )
    <div class="home-slider owl-carousel">
        @foreach( $sliders as $slider )

        <div class="slide-item slider-content-align-{{$slider->text_alignment}}"> 
            <img class="img-fluid" src="/uploads/{{$slider->photo}}" alt="" />
            @if(
                !empty(translateField($slider->button_text))
                ||
                !empty(translateField($slider->text))
                ||
                !empty($slider->button_url)
            )
            <div class="home-slider-content-layer">
                <div class="content">
                    @if(!empty(translateField($slider->top_text)))
                        <h3> {{translateField($slider->top_text)}} </h3>
                    @endif    
                    @if(!empty(translateField($slider->text)))
                        <p> {{translateField($slider->text)}} </p>
                    @endif    
                    @if(!empty($slider->button_url))
                        <a href="{{$slider->button_url}}"> 
                             @if( !empty(translateField($slider->button_text)) )
                                {{translateField($slider->button_text)}}
                             @else
                                @if( session('sess_lang_name') == "English" ) Learn More @else  اعرف اكثر  @endif
                             @endif                        
                        </a>
                    @endif
                </div>
            </div>
            @endif
        </div>

        @endforeach
    </div>
    @endif
    <!-- End Slider Section -->


    @if ($home_1_page_items->service_on_slider_status == 'Show')
        {{-- <section class="services-section-home3 pt-0 pb-90">
    <div class="auto-container">
        <div class="outer-box">
            <div class="row row-cols-sm-2 row-cols-md-3 row-cols-xl-5 justify-content-center">
                @foreach ($services->take($home_1_page_items->service_on_slider_how_many) as $service)
                <div class="service-block-new-3 at-home6 col wow fadeInUp">
                    <div class="inner-box ">
                        <i class="icon {{ $service->icon }}"></i>
                        <h6 class="title"><a href="{{ route('service',$service->slug) }}">{{ $service->name }}</a></h6>
                        <div class="text">{!! str_replace(["<p>", "</p>"], ["", ""], clean(nl2br($service->short_description))) !!}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section> --}}
    @endif


    @if ($home_1_page_items->welcome_status == 'Show')
        <div class="py-5">
            <div class="container">
                <div class="row">
                    <div class="col-lg-5">
                        <div>
                            <img class="img-fluid" src="{{ asset('uploads/' . $welcome_one_items->photo1) }}"
                                alt="{{ translateField($welcome_one_items->heading) }}" />
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div>
                            <h3 class="fw-bold mb-3">{{ translateField($welcome_one_items->heading) }}</h3>
                            <div class="text-secondary fs-5 mb-3">
                                {!! nl2br(translateField($welcome_one_items->text)) !!}
                            </div>

                            <a href="{{ $welcome_one_items->button_url }}" class="btn btn-info text-white rounded-1"><span
                                    class="btn-title">
                                @if( session('sess_lang_name') == "English" ) Learn More @else اعرف اكثر @endif
                                </span></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <section class="py-5 why-us" style="background-image: url({{ asset('assets/images/why-sanda.png') }})">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <h2 class="my-3 fw-bold text-white text-center">
                        @if( session('sess_lang_name') == "English" ) Why Choose Sandah? @else لماذا تختار سندة @endif
                    </h2>
                </div>
                
                <div class="col-lg-4">
                    <div class="p-5 text-center text-white">
                        
                        <i class="icon display-3 flaticon-teaching"></i>
                        <h5 class="mb-2 fw-bold">
                            @if( session('sess_lang_name') == "English" ) The simplest procedures in the fastest possible way. @else أبسط الإجراءات بأسرع الطرق الممكنة @endif    
                        </h5>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="p-5 text-center text-white">
                        
                        <i class="icon display-3 flaticon-completed-task"></i>
                        <h5 class="mb-2 fw-bold">
                            @if( session('sess_lang_name') == "English" ) Flexible repayment terms tailored to your needs. @else شروط سداد مرنة تناسب إحتياجاتك @endif
                        </h5>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="p-5 text-center text-white">
                        
                        <i class="icon display-3 flaticon-success"></i>
                        <h5 class="mb-2 fw-bold">
                            @if( session('sess_lang_name') == "English" ) Financing without complex guarantees. @else تمويل بدون ضمانات مُعقدة @endif
                        </h5>
                    </div>
                </div>
                    
                @if(0)
                    @foreach ($why_choose_one_item_elements as $item)
                        <div class="col-lg-4">
                            <div class="p-5 text-center text-white">
                                {{-- <img class="mb-3" style="width:60px"
                                src="assets/images/icons/01.png" alt="" /> --}}
                                <i class="icon display-3 {{ $item->icon }}"></i>
                                <h5 class="mb-2 fw-bold">{!! str_replace(['<p>', '</p>'], ['', ''], clean($item->heading)) !!}</h5>
                            </div>
                        </div>
                    @endforeach
                @endif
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
                        <div class="counter-number" data-target="70000">0</div>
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

    {{-- Services --}}
    <section class="py-4">
        <div class="container">
            <div class="row position-relative">
                <h2 class="fw-bold">
                    @if( session('sess_lang_name') == "English" ) Our Clients' Success Stories @else قصص نجاح عملائنا @endif    
                </h2>
                <div class="store-slider owl-carousel">
                    @foreach ($services as $service)
                        <div class="item-slide py-4 px-3">
                            <div class="p-3 shadow rounded-4">
                                <div class="store-image rounded-4 position-relative d-flex align-items-center justify-content-center mb-3"
                                    style="background-image: url({{ asset('uploads/' . $service->photo) }})">
                                    <a class="media-watch video-player-link" data-video-url="{{$service->phone}}"><i class="fa-regular fa-circle-play"></i></a>
                                </div>
                                <h6 class="mb-2">{{ translateField($service->name) }}</h6>
                                <a class="text-success-dark video-player-link" data-video-url="{{$service->phone}}">شاهد
                                    الفيديو
                                </a>
                                {{-- <a href="{{ route('service', $service->slug) }}" class="read-more"></a> --}}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Portfilio \ Projects --}}
    <section class="py-4">
        <div class="container">
            <div class="row position-relative">
                <div class="col-lg-12">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h2 class="mb-0 fw-bold">
                            @if( session('sess_lang_name') == "English" ) Sandah Financing Programs @else برامج سندة التمويليه  @endif
                            </h2><a class="btn btn-primary" href="/financing"> @if( session('sess_lang_name') == "English" ) Funding Request @else  طلب تمويل  @endif </a>
                    </div>
                </div>
                <div class="col-lg-6 d-none">
                    @foreach ($portfolios->take($home_1_page_items->portfolio_how_many) as $key => $portfolio)
                        @if ($key == 0)
                            <div class="p-3 shadow rounded-4">
                                <div class="store-image rounded-4 position-relative d-flex align-items-center justify-content-center mb-3"
                                    style="background-image: url({{ asset('uploads/' . $portfolio->photo) }})"></div>
                                <div class="d-flex align-items-center justify-content-between">
                                    <h6 class="fw-bold mb-2">{{ translateField($portfolio->name) }}</h6>
                                    <a href="/portfolio/{{$portfolio->id}}" class="lh-sm text-success-dark">
                                        @if( session('sess_lang_name') == "English" ) Show Details @else عرض التفاصيل @endif
                                        </a>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </div>
                <div class="col-lg-12 mt-5">
                    <div class="store-slider owl-carousel" >
                        
                        @foreach ($portfolios as $key => $portfolio)
                            {{-- {{ $key }} --}}
                            @if (1)
                                <div class="item-slide py-1 px-3 mt-3">
                                    <div class="p-2 shadow rounded-3 h-100 text-center">
                                        <div class="finantional-bg position-relative rounded-3 w-100 store-image"
                                            style="background-image: url({{ asset('uploads/' . $portfolio->photo) }})">
                                        </div>
                                     
                                        <a class="d-block mt-3" href="/portfolio/{{$portfolio->id}}">{{ translateField($portfolio->name) }}</a>
                                    </div>
                                </div>
                            @endif
                        @endforeach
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
                    <h4 class="partner-title mb-0 fw-bold text-white py-3 px-5 d-inline-block">
                        @if( session('sess_lang_name') == "English" ) Shareholders @else المساهمين @endif    
                    </h4>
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
                        {{-- <div class="item-slide p-3">
                            <div class="bg-white text-center py-4 px-3 shadow rounded-4"> <img class="d-inline-block w-75"
                                    src="assets/images/partener-02.png" alt="" />
                                {{-- <p class="small fw-bold mb-0">البنك العربي الافريقي يعد من أكبر المساهمين و الداعمين لشركه
                                    سندة</p> --
                            </div>
                        </div> --}}
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Payment GetWay --}}
    <section class="py-4">
        <div class="container p-4 rounded-4 bg-light">
            <div class="row position-relative align-items-center">
                <div class="col-lg-3 ps-4">
                    <h5 class="mb-0 partner-title mb-0 fw-bold text-white py-3 px-5 d-inline-block">
                        @if( session('sess_lang_name') == "English" ) Electronic Payment @else الدفع الالكتروني @endif
                    </h5>
                </div>
                <div class="col-lg-9">
                    <div class="mt-4 text-center"><img class="w-100" src="assets/images/payment.png" alt="" />
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($home_1_page_items->video_one_status == 'Show')
        {{-- <section class="video-section-new-3">
            <div class="auto-container">
                <div class="video-box-new-3">
                    <div class="bg">
                        <div class="bg bg-image"
                            style="background-image: url({{ asset('uploads/' . $video_one_items->photo) }})"></div>
                        <div class="overlay"></div>
                    </div>
                    <div class="content">
                        <div class="btn-box">
                            <a href="https://www.youtube.com/watch?v={{ $video_one_items->youtube_video_id }}"
                                class="play-now" data-fancybox="gallery" data-caption=""><i class="icon fa fa-play"
                                    aria-hidden="true"></i><span class="ripple"></span></a>
                        </div>
                        <h2 class="title">{{ $video_one_items->heading }}</h2>
                    </div>
                </div>
            </div>
        </section> --}}
    @endif


    @if ($home_1_page_items->fun_fact_status == 'Show')
        {{-- <section class="fun-fact-section-new-3">
            <div class="auto-container">
                <div class="outer-box">
                    <div class="row">
                        <div class="title-column col-lg-6">
                            <div class="inner-column">
                                <div class="sec-title light">
                                    <span class="sub-title">{{ $fun_facts->subheading }}</span>
                                    <h2>{{ $fun_facts->heading }}</h2>
                                    <div class="text">
                                        {!! str_replace(['<p>', '</p>'], ['', ''], clean(nl2br($fun_facts->text))) !!}
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="column col-lg-6">
                            <div class="fact-counter">
                                <div class="row">
                                    @foreach ($fun_fact_elements as $item)
                                        <div class="counter-block-new-3 col-lg-4 col-md-4 col-sm-6 wow fadeInUp">
                                            <div class="inner">
                                                <div class="content">
                                                    <i class="icon {{ $item->icon }}"></i>
                                                    <div class="count-box"><span class="count-text" data-speed="3000"
                                                            data-stop="{{ $item->number }}">0</span></div>
                                                    <h6 class="counter-title">{{ $item->name }}</h6>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}
    @endif


    @if ($home_1_page_items->portfolio_status == 'Show')
        {{-- <section class="projects-section-home3">
            <div class="upper-box">
                <div class="auto-container">
                    <div class="sec-title">
                        <span class="sub-title">{{ $home_1_page_items->portfolio_subheading }}</span>
                        <h2>{!! str_replace(['<p>', '</p>'], ['', ''], clean(nl2br($home_1_page_items->portfolio_heading))) !!}</h2>
                    </div>
                </div>
            </div>
            <div class="carousel-outer">
                <div class="projects-carousel owl-carousel owl-theme default-navs">
                    @foreach ($portfolios->take($home_1_page_items->portfolio_how_many) as $portfolio)
                        <div class="project-block-home3">
                            <div class="image-box">
                                <figure class="image"><a href="{{ asset('uploads/' . $portfolio->photo) }}"
                                        class="lightbox-image"><img src="{{ asset('uploads/' . $portfolio->photo) }}"
                                            alt=""></a> </figure>
                                <div class="caption-box">
                                    <h4 class="title"><a
                                            href="{{ route('portfolio', $portfolio->slug) }}">{{ $portfolio->name }}</a>
                                    </h4>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section> --}}
    @endif

    @if ($home_1_page_items->blog_status == 'Show')
        {{-- <section class="news-section">
            <div class="auto-container">
                <div class="sec-title text-center">
                    <span class="sub-title">{{ $home_1_page_items->blog_subheading }}</span>
                    <h2>{!! str_replace(['<p>', '</p>'], ['', ''], clean(nl2br($home_1_page_items->blog_heading))) !!}</h2>
                </div>
                <div class="row">
                    @foreach ($posts->take($home_1_page_items->blog_how_many) as $post)
                        <div class="news-block col-lg-4 col-md-6 col-sm-12 wow fadeInUp">
                            <div class="inner-box">
                                <div class="image-box">
                                    <figure class="image"><a href="{{ route('post', $post->slug) }}"><img
                                                src="{{ asset('uploads/' . $post->photo) }}" alt=""></a></figure>
                                </div>
                                <div class="content-box">
                                    <span class="date">{{ $post->created_at->format('d M, Y') }}</span>
                                    <ul class="post-info">
                                        <li><i class="fa fa-user-circle"></i> {{ __('by Admin') }}</li>
                                    </ul>
                                    <h4 class="title"><a
                                            href="{{ route('post', $post->slug) }}">{{ $post->title }}</a>
                                    </h4>
                                    <a href="{{ route('post', $post->slug) }}" class="read-more">{{ __('Read More') }}
                                        <i
                                            class="@if (session('sess_lang_direction') == 'Right to Left (RTL)') fa fa fa-long-arrow-alt-left @else fa fa-long-arrow-alt-right @endif"></i></a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section> --}}
    @endif


    @if ($home_1_page_items->feature_status == 'Show')
        {{-- <section class="features-section-two pt-0">
            <div class="auto-container">
                <div class="outer-box">
                    <div class="row">
                        <div class="title-column col-lg-3">
                            <div class="inner-column">
                                <h4 class="title">
                                    {!! str_replace(['<p>', '</p>'], ['', ''], clean(nl2br($feature_one_items->text))) !!}
                                </h4>
                                <figure class="image"><img src="{{ asset('uploads/' . $feature_one_items->photo) }}"
                                        alt=""></figure>
                            </div>
                        </div>
                        @foreach ($feature_one_item_elements as $item)
                            <div class="feature-block-two col-lg-3 col-md-4 col-sm-6">
                                <div class="inner-box">
                                    <i class="icon {{ $item->icon }}"></i>
                                    <h5 class="title">{{ $item->heading }}</h5>
                                    <div class="text">
                                        {!! str_replace(['<p>', '</p>'], ['', ''], clean(nl2br($item->text))) !!}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section> --}}
    @endif


    @if ($home_1_page_items->testimonial_status == 'Show')
        {{-- <section class="testimonial-section-home5-v2">
            <div class="bg bg-pattern-7"></div>
            <div class="auto-container">
                <div class="row">
                    <div class="title-column col-xl-3 col-lg-12">
                        <div class="sec-title">
                            <span class="sub-title">{{ $home_1_page_items->testimonial_subheading }}</span>
                            <h2>{!! str_replace(['<p>', '</p>'], ['', ''], clean(nl2br($home_1_page_items->testimonial_heading))) !!}</h2>
                            <div class="text">
                                {!! str_replace(['<p>', '</p>'], ['', ''], clean(nl2br($home_1_page_items->testimonial_text))) !!}
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-column col-xl-9 col-lg-12">
                        <div class="inner-column">
                            <div class="testimonial-carousel owl-carousel owl-theme">
                                @foreach ($testimonials as $testimonial)
                                    <div class="testimonial-block-home5-v2">
                                        <div class="inner-box">
                                            <div class="content-box">
                                                <div class="thumb"><img
                                                        src="{{ asset('uploads/' . $testimonial->photo) }}"
                                                        alt="">
                                                </div>
                                                <div class="rating">
                                                    @for ($i = 1; $i <= 5; $i++)
                                                        @if ($i <= $testimonial->rating)
                                                            <i class="fas fa-star"></i>
                                                        @else
                                                            <i class="far fa-star"></i>
                                                        @endif
                                                    @endfor
                                                </div>
                                                <div class="text">
                                                    {!! clean(nl2br($testimonial->comment)) !!}
                                                </div>
                                            </div>
                                            <div class="info-box">
                                                <h6 class="name">{{ $testimonial->name }}</h6>
                                                <span class="designation">{{ $testimonial->designation }}</span>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}
    @endif

    @if ($home_1_page_items->client_status == 'Show')
        {{-- <section class="clients-section">
            <div class="auto-container">
                <div class="sponsors-outer">
                    <ul class="clients-carousel owl-carousel owl-theme">
                        @foreach ($clients as $item)
                            <li class="client-block">
                                @if ($item->url != '')
                                    <a href="{{ $item->url }}">
                                        <img src="{{ asset('uploads/' . $item->photo) }}" alt="">
                                    </a>
                                @else
                                    <a href="javascript:void;">
                                        <img src="{{ asset('uploads/' . $item->photo) }}" alt="">
                                    </a>
                                @endif
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div> --}}
        </section>
    @endif
    
@endsection



<!-- Popup container -->
<div id="video-popup" class="popup">
    <div class="popup-content">
        <span class="close">&times;</span>
        <iframe id="video-frame" width="100%" height="100%" frameborder="0" allow="accelerometer; autoplay; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
</div>
<style>
.video-player-link {
    cursor: progress;
}
/* Popup container (hidden by default) */
.popup {
    display: none;
    position: fixed;
    z-index: 1;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0,0,0,0.7);
    z-index: 999999;
        
}

/* Popup content */
.popup-content {
    position: relative;
    margin: auto;
    top: 10%;
    max-width: 90%;
    max-height: 80%;
    background: white;
    padding: 20px;
    border-radius: 8px;
}

/* Close button */
.close {
    position: absolute;
    top: 0;
    right: 10px;
    color: black;
    font-size: 30px;
    font-weight: bold;
    cursor: pointer;
}

/* Responsive iframe */
#video-frame {
    width: auto;
    height: auto;
    min-height: 400px;
    margin: 0 auto;
    display: table;
}
</style>
<script>
// Get the elements
function convertToEmbedUrl(url) {
    let videoId = null;

    // Check for short URL format (https://youtu.be/[videoId])
    const shortUrlRegex = /https:\/\/youtu\.be\/([a-zA-Z0-9_-]+)/;
    const longUrlRegex = /https:\/\/www\.youtube\.com\/(?:watch\?v=|embed\/)([a-zA-Z0-9_-]+)/;

    // Check if the URL matches the short URL format
    const shortMatch = url.match(shortUrlRegex);
    if (shortMatch) {
        videoId = shortMatch[1];  // Extract video ID
    } else {
        // Check if the URL matches the long URL format
        const longMatch = url.match(longUrlRegex);
        if (longMatch) {
            videoId = longMatch[1];  // Extract video ID
        }
    }

    // If we found a valid video ID, return the embed URL
    if (videoId) {
        return `https://www.youtube.com/embed/${videoId}`;
    } else {
        return null;  // Invalid URL format
    }
}

const popup = document.getElementById('video-popup');
const iframe = document.getElementById('video-frame');
const closeButton = document.querySelector('.close');

document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".video-player-link").forEach(function (element) {
        element.style.cursor = "pointer"; 
        element.addEventListener("click", function () {
            const videoUrl = this.getAttribute('data-video-url');
            iframe.src = convertToEmbedUrl(videoUrl); // Set the iframe source to the video URL
            popup.style.display = 'block'; // Show the popup        
        });
    });
});
// setTimeout(function () {
//     jQuery(document).on("click", '.video-player-link', function (e) {
//         e.preventDefault();
//         const videoUrl = jQuery(this).attr('data-video-url');
//         iframe.src = convertToEmbedUrl(videoUrl); // Set the iframe source to the video URL
//         popup.style.display = 'block'; // Show the popup    
//     });
// }, 1100);

// Close the popup
closeButton.addEventListener('click', () => {
    popup.style.display = 'none'; // Hide the popup
    iframe.src = ''; // Stop the video when closing the popup
});

</script>
