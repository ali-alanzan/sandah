@extends('front.layouts.master')

@section('seo_title', $global_other_page_items->page_blog_seo_title)
@section('seo_meta_description', $global_other_page_items->page_blog_seo_meta_description)

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-12">
                <div class="bg-image rounded-4 p-5 mb-5" style="background-image: url({{ asset('uploads/blog-sanda-banner.jpeg') }});position: relative;min-height: 300px;">
                    <div class="w-80 text-center"><img class="mb-3 d-none" style="" src="assets/images/log.png"
                            alt="" />
                        <div class="home-slider-content-layer blog-slider-content-layer">
                            <div class="content" style="min-height: auto;">
                                <h3 class="fw-bold">{{ translateField($other_page_items->page_pricing_title) }}</h3>
                                <p>{{ translateField($other_page_items->page_pricing_seo_title) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @foreach ($posts as $item)
                <div class="col-lg-6">
                    <div class="d-flex flex-wrap flex-md-nowrap gap-3 mb-3 shadow rounded-2 p-3">
                        <div>
                            <a href="{{ route('post', $item->slug) }}">
                                <img class="post-image rounded-2" src="{{ asset('uploads/' . $item->photo) }}"
                                    alt="" />
                            </a>
                        </div>
                        <div class="flex-grow-1">
                            <h5 class="fw-bold mb-2 text-dark">{{ translateField($item->title) }}</h5>
                            <p class="small text-secondary mb-2">
                                {{ \Illuminate\Support\Str::words(strip_tags(translateField($item->description)), 80) }}
                            </p>
                            <a href="{{ route('post', $item->slug) }}" class="read-more">{{ __('Read More') }} <i
                                    class="fa @if (session('sess_lang_direction') == 'Right to Left (RTL)') fa-long-arrow-alt-left @else fa-long-arrow-alt-right @endif"></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
