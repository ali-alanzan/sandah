@extends('front.layouts.master')

@section('seo_title', translateField($portfolio->name))
@section('seo_meta_description', $portfolio->seo_meta_description)

@section('content')

<section class="project-details" style="margin-bottom: 50px;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="project-details__top">
                    <div class="project-details__img">
                        <img style="max-width: 100%;margin-top: 70px;" src="{{ asset('uploads/'.$portfolio->photo) }}" alt="{{ translateField($portfolio->name) }}">
                    </div>
                </div>
            </div>
        </div>

        <div class="project-details__content">
            <div class="row">
                <div class="col-xl-12">
                    <div class="project-details__content-left">
                        <h3 class="mb-4 mt-5">{{ translateField($portfolio->name) }}</h3>
                        <p>
                            {!! clean(translateField($portfolio->description)) !!}
                        </p>
                    </div>
                    <div class="project-details__content-left">
                        <a class="btn btn-sm px-3 py-2 btn-primary rounded-4" href="https://sandah.org/financing">طلب تمويل</a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>
@endsection