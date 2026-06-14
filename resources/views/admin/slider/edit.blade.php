@extends('admin.layouts.master')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ __('Edit Slider') }}</h1>
    <a href="{{ route('admin_slider_index') }}" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-bars"></i> {{ __('All Items') }}
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('admin_slider_update',$slider->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Existing Photo') }}</label>
                        <div><img src="{{ asset('uploads/'.$slider->photo) }}" alt="" class="w_200"></div>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Change Photo') }}</label>
                        <div><input type="file" name="photo"></div>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Top Text [AR]') }}</label>
                        <input type="text" name="top_text[ar]" class="form-control"  value="{{ json_decode($slider->top_text, true)["ar"] ?? "" }}">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Top Text [EN]') }}</label>
                        <input type="text" name="top_text[en]" class="form-control"  value="{{ json_decode($slider->top_text, true)["en"] ?? "" }}">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Text [AR]') }}</label>
                        <textarea name="text[ar]" class="form-control h_100" cols="30" rows="10">{{ json_decode($slider->text, true)["ar"] ?? "" }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Text [EN]') }}</label>
                        <textarea name="text[en]" class="form-control h_100" cols="30" rows="10">{{ json_decode($slider->text, true)["en"] ?? "" }}</textarea>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Button Text [AR]') }}</label>
                        <input type="text[ar]" name="button_text[ar]" class="form-control" value="{{ json_decode($slider->button_text, true)["ar"] ?? "" }}">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Button Text [EN]') }}</label>
                        <input type="text[en]" name="button_text[en]" class="form-control" value="{{ json_decode($slider->button_text, true)["en"] ?? "" }}">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Button URL') }}</label>
                        <input type="text" name="button_url" class="form-control" value="{{ $slider->button_url }}">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Content Alignment') }}</label>
                        <select name="text_alignment">
                            <option value="center" @if( $slider->text_alignment == "center" ) selected  @endif> center </option>
                            <option value="left" @if( $slider->text_alignment == "left" ) selected  @endif> left </option>
                            <option value="right" @if( $slider->text_alignment == "right" ) selected  @endif> right </option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success mb-50 btn-common">{{ __('Update') }}</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection