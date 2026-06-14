@extends('admin.layouts.master')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ __('Edit FAQ') }}</h1>
    <a href="{{ route('admin_faq_index') }}" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-bars"></i> {{ __('All Items') }}
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('admin_faq_update',$faq->id) }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="" class="form-label">{{ __('Question (AR)') }}*</label>
                <input type="text" name="question[ar]" class="form-control" value="{{ translateField($faq->question, 'ar') }}">
            </div>
            <div class="mb-3">
                <label for="" class="form-label">{{ __('Question (EN)') }}*</label>
                <input type="text" name="question[en]" class="form-control" value="{{ translateField($faq->question, 'en') }}">
            </div>
            
            <div class="mb-3">
                <label for="" class="form-label">{{ __('Answer (AR)') }}*</label>
                <textarea name="answer[ar]" class="form-control editor" cols="30" rows="10">{{ translateField($faq->answer, 'ar') }}</textarea>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">{{ __('Answer (EN)') }}*</label>
                <textarea name="answer[en]" class="form-control editor" cols="30" rows="10">{{ translateField($faq->answer, 'en') }}</textarea>
            </div>
            <button type="submit" class="btn btn-success mb-50 btn-common">{{ __('Update') }}</button>
        </form>
    </div>
</div>
@endsection