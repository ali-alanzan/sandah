@extends('front.layouts.master')

@section('seo_title', __('Success Stories'))
@section('seo_meta_description', $global_other_page_items->page_services_seo_meta_description)

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-lg-12">
                <div class="bg-image rounded-4 p-5 mb-5"
                    style="background-image: url({{ asset('uploads/' . $page_data->home_2_contact_photo) }})">
                    <div class="w-80 text-center"><img class="mb-3" style="height: 120px" src="assets/images/log.png"
                            alt="" />
                        <h3 class="fw-bold text-white">{{ translateField($other_page_items->page_testimonials_title) }}</h3>
                        <p class="text-light mb-0">{{ translateField($other_page_items->page_testimonials_seo_title) }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <section class="pb-4">
        <div class="container">
            <div class="row position-relative">
                <h2 class="fw-bold">{{ translateField($other_page_items->page_testimonials_seo_meta_description) }}</h2>
                <div class="store-slider owl-carousel">
                    @foreach ($services as $service)
                        <div class="item-slide py-4 px-3">
                            <div class="p-3 shadow rounded-4">
                                <div class="store-image rounded-4 position-relative d-flex align-items-center justify-content-center mb-3"
                                    style="background-image: url({{ asset('uploads/' . $service->photo) }})">
                                    <a class="media-watch video-player-link"  data-video-url="{{$service->phone}}">
                                        <i class="fa-regular fa-circle-play"></i>
                                    </a>
                                </div>
                                <h6 class="mb-2">{{ translateField($service->name) }}</h6>
                                <a class="text-success-dark video-player-link"  data-video-url="{{$service->phone}}">شاهد
                                    الفيديو</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="py-4">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bg-image rounded-4 p-5" style="background-image: url('{{asset('uploads/faq-sanda-banner.jpeg')}}')">
                        <div class="w-80 text-center" style="visibility:hidden;">
                            <h3 class="fw-bold text-white">
                                {{ translateField($other_page_items->page_search_seo_title) }}
                            </h3>
                            <p class="text-light mb-3">
                                {{ translateField($other_page_items->page_search_seo_meta_description) }}
                            </p>
                            <a class="btn btn-light" href="#">{{ __('FAQ') }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="pt-4 pb-5">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="accordion" id="accordionExample">
                        @foreach ($faqs as $index => $faq)
                            <div class="shadow-sm accordion-item mb-3 rounded-4 border border-light">
                                <h2 class="accordion-header"><button class="accordion-button rounded-4" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#collapseOne-{{ $index }}"
                                        aria-expanded="true"
                                        aria-controls="collapseOne-{{ $index }}">{{ translateField($faq->question) }}</button>
                                </h2>
                                <div class="accordion-collapse collapse {{ $index == 0 ? 'show' : '' }}"
                                    id="collapseOne-{{ $index }}" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">{!! translateField($faq->answer) !!}</div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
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