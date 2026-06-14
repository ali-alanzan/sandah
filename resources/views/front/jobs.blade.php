@extends('front.layouts.master')

@section('seo_title', 'Apply A job')
{{-- @section('seo_meta_description', $portfolio->seo_meta_description) --}}

@section('content')
    <div class="container py-5">
        <form method="POST" action="{{ route('job.request') }}" class="row">
            @csrf

            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session()->get('success') }}
                </div>
            @endif


            <div class="col-lg-12">
                <div class="bg-image rounded-4 p-5 mb-5" style="background-image: url('{{asset('uploads/jobs-sanda-banner.jpeg')}}')">
                    <div class="w-80 mb-5">
                        <h3 class="fw-bold text-white">{{ translateField($other_page_items->page_faq_title) }}</h3>
                        <p class="text-light mb-5 pb-5 invisible">{{ translateField($other_page_items->page_faq_seo_title) }}</p>
                    </div>
                </div>
            </div>

            {{-- `branch`, `job_title`, `name`, `phone`, `email` --}}

            <div class="col-lg-10 mx-auto">
                <div class="bg-white rounded-4 shadow py-4 px-3 mb-4" style="margin-top: -135px">
                    <h6 class="mb-3 fw-bold">{{ translateField($other_page_items->page_faq_seo_meta_description) }}</h6>
                    @if( 0 )
                        <div class="mb-3">
                            <select class="form-select border border-light rounded-4" name="branch" required>
                                <option value="">حدد الفرع المراد التقديم به </option>
                                @foreach ($brances as $item)
                                    <option value="{{ $item->name }} - ({{ $item->designation }})">{{ $item->name }} -
                                        ({{ $item->designation }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <select class="form-select border border-light rounded-4" name="job_title" required>
                                <option value="">حدد الوظيفه</option>
                                @foreach ($jobs as $item)
                                    <option value="{{ $item->item }}">{{ $item->item }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <input class="form-control border border-light rounded-4" name="name" type="text"
                                placeholder="الاسم" required />
                        </div>
                        <div class="mb-3">
                            <input class="form-control border border-light rounded-4" name="phone" type="text"
                                placeholder="رقم الهاتف" required />
                        </div>
                        <div class="mb-3">
                            <input class="form-control border border-light rounded-4" name="email" type="text"
                                placeholder="البريد الالكتروني" required />
                        </div>
                        <div class="d-grid">
                            <button class="btn btn-primary rounded-4" type="submit">ارسال</button>
                        </div>
                    @endif
                </div>
            </div>
    </div>
    </div>
@endsection
