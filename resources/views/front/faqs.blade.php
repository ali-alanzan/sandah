@extends('front.layouts.master')

@section('seo_title', translateField($global_other_page_items->page_search_seo_title))
@section('seo_meta_description', translateField($global_other_page_items->page_search_seo_meta_description))

@section('content')
<section class="page-title">
    <div class="auto-container">
        <div class="col-lg-12">
            <div class="bg-image rounded-4 p-5 mb-5" style="background-image: url({{ asset('uploads/faq-sanda-banner.jpeg') }})">
                <div class="w-80 text-center" style="visibility:hidden;"><img class="mb-3" style="height: 120px" src="assets/images/log.png"
                        alt="" />
                    <h3 class="fw-bold text-white">{{ translateField($global_other_page_items->page_search_seo_title) }}</h3>
                    <p class="text-light mb-0">{{ translateField($global_other_page_items->page_search_seo_meta_description) }}</p>
                </div>
            </div>
        </div>
        
    </div>
</section>
<section class="">
    <div class="container">
        <div class="row">
            <div class="col">
                <ul class="accordion-box wow fadeInRight">
                    @foreach($faqs as $faq)
                    <li class="accordion block @if($loop->iteration == 1) active-block @endif">
                        <div class="acc-btn @if($loop->iteration == 1) active @endif">
                            <div class="icon fa @if($loop->iteration == 1) fa-minus @else fa-plus @endif "></div>
                            {{ translateField($faq->question) }}
                            
                        </div>
                        <div class="acc-content @if($loop->iteration == 1) current @endif">
                            <div class="content">
                                <div class="text">
                                    {!! clean(translateField($faq->answer)) !!}
                                </div>
                            </div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</section>
@endsection

<style>
    .accordion.block {
        background-color: #eee;
        padding: 10px 20px;
        margin: 10px auto;
        list-style: none;
    }
    .accordion.block > .acc-btn {
        cursor: pointer;
    }
    
    .accordion.block:not(.active-block) > .acc-content {
        display: none;
    }
    
    .accordion.block > .acc-content span {
        background-color: transparent !important;
    }
</style>

<script>
    setTimeout(function () {
        jQuery(".acc-btn").on("click", function () {
            var _btn = jQuery(this);
            if( jQuery(".icon", _btn).hasClass("fa-minus") ){
                _btn.parent().removeClass("active-block");
                jQuery(".icon", _btn).removeClass("fa-minus").addClass("fa-plus");
            } else {
                jQuery(".accordion.block.active-block .icon").removeClass("fa-minus").addClass("fa-plus");
                jQuery(".accordion.block").removeClass("active-block");
                _btn.parent().addClass("active-block");
                jQuery(".icon", _btn).removeClass("fa-plus").addClass("fa-minus");
            }
        });
    }, 1100);
</script>
