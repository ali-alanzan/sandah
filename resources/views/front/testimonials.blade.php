@extends('front.layouts.master')

@section('seo_title', __('Our branches'))
@section('seo_meta_description', translateField($global_other_page_items->page_testimonials_seo_meta_description))

@section('content')

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-12">
                <div class="bg-image rounded-4 p-5 mb-5"
                    style="background-image: url({{ asset('uploads/branches-sanda-banner.jpeg') }})">
                    <div class="w-80 text-center" style="visibility:hidden;"><img class="mb-3" style="height: 120px" src="assets/images/log.png"
                            alt="" />
                        <h3 class="fw-bold text-white">{{ translateField($other_page_items->page_portfolios_title) }}</h3>
                        <p class="text-light mb-0">{{ translateField($other_page_items->page_portfolios_seo_title) }}</p>
                    </div>
                </div>
            </div>

            @if ($main)
                <div class="col-lg-12">
                    <div class="border border-dark py-4 px-2 rounded-4 shadow sm text-center mb-4">
                        <h4 class="fw-bold mb-3">{{ translateField($main->name) }}</h4>
                        @if( isset($main->designation) )
                            <p class="border-bottom text-secondary pb-3 mb-3">{{ translateField($main->designation) }}</p>
                        @endif
                        <div class="text-center">
                            <i class="fa-solid fa-phone text-success-dark me-2"> </i>
                            @php
                                $phonenumbers = explode('-', $main->comment);
                            @endphp

                            @if (count($phonenumbers) > 0)

                                @foreach ($phonenumbers as $key => $phonenumber)
                                    <a class="text-dark" href="tel:{{ $phonenumber }}">{{ $phonenumber }}</a>
                                    @if (count($phonenumbers) != $key + 1)
                                        <span class="mx-1">-</span>
                                    @endif
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            @endif
            <div class="col-lg-12 mb-4">
                <iframe class="p-0 rounded-4 shadow w-100"
                    src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d13813.061942470618!2d31.336414941958036!3d30.05792367083363!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1z2YHYsdmI2Lkg2YXYp9mD2K_ZiNmG2YTYsiDZhdiv2YrZhtipINmG2LXYsQ!5e0!3m2!1sen!2seg!4v1738703271238!5m2!1sen!2seg"
                    frameborder="0" style="border:0;height:300px" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"> </iframe>
            </div>

            @foreach ($testimonials as $testimonial)
                <div class="col-lg-3">
                    <div class="border border-light p-3 rounded-4 shadow-sm text-center mb-3">
                        <h6 class="fw-bold mb-3">{{ translateField($testimonial->name) }}</h6>
                        <p class="small border-bottom text-secondary pb-3 mb-3">{{ translateField($testimonial->designation) }}</p>
                        <div class="text-center small">
                            <i class="fa-solid fa-map text-success-dark me-2"> </i>
                            @if (!empty($testimonial->comment))
                                <a class="text-dark" href="{{ $testimonial->comment }}">إظهار على الخريطة</a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <section class="pt-120 pb-120">
        <div class="auto-container">
            <div class="row">
                <div class="testimonial-column col-xl-12 col-lg-12">
                    <div class="inner-column">
                        <div class="testimonial-carousel-one owl-carousel default-navs">
                            @foreach ($testimonials as $testimonial)
                                <div class="testimonial-block">
                                    <div class="inner-box">
                                        <div class="content-box">
                                            <div class="text">
                                                {!! clean(nl2br($testimonial->comment)) !!}
                                            </div>
                                        </div>
                                        <div class="info-box">
                                            <div class="rating">
                                                @for ($i = 1; $i <= 5; $i++)
                                                    @if ($i <= $testimonial->rating)
                                                        <i class="fas fa-star"></i>
                                                    @else
                                                        <i class="far fa-star"></i>
                                                    @endif
                                                @endfor
                                            </div>
                                            <figure class="thumb"><img src="{{ asset('uploads/' . $testimonial->photo) }}"
                                                    alt=""></figure>
                                            <h5 class="name">{{ $testimonial->name }}</h5>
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
    </section>
@endsection
