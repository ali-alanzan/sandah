@extends('admin.layouts.master')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ __('Create Slider') }}</h1>
    <a href="{{ route('admin_slider_index') }}" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-bars"></i> {{ __('All Items') }}
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('admin_slider_store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Photo') }} *</label>
                        <div><input type="file" name="photo"></div>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Top Text [AR]') }}</label>
                        <input type="text" name="top_text[ar]" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Top Text [EN]') }}</label>
                        <input type="text" name="top_text[en]" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Text [AR]') }}</label>
                        <textarea name="text[ar]" class="form-control h_100" cols="30" rows="10"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Text [EN]') }}</label>
                        <textarea name="text[en]" class="form-control h_100" cols="30" rows="10"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Button Text [AR]') }}</label>
                        <input type="text" name="button_text[ar]" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Button Text [EN]') }}</label>
                        <input type="text" name="button_text[en]" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Button URL') }}</label>
                        <input type="text" name="button_url" class="form-control" value="{{ old('button_url') }}">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Content Alignment') }}</label>
                        <select name="text_alignment">
                            <option value="center"> center </option>
                            <option value="left"> left </option>
                            <option value="right"> right </option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success mb-50 btn-common">{{ __('Submit') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection