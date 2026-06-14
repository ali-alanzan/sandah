@extends('admin.layouts.master')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ __('Create Testimonial') }}</h1>
        <a href="{{ route('admin_testimonial_index') }}" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i
                class="fas fa-bars"></i> {{ __('All Items') }}
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin_testimonial_store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Name (AR)') }} *</label>
                            <input type="text" name="name[ar]" class="form-control" value="{{ old('name[ar]') }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Name (EN)') }} *</label>
                            <input type="text" name="name[en]" class="form-control" value="{{ old('name[en]') }}">
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Main Branch') }} *</label>
                            <select name="rating" class="form-select">
                                <option value="">{{ __('Choose an answer') }}</option>
                                <option value="1" @if (old('rating') == 1) selected @endif>{{ _('yes') }}</option>
                                <option value="2" @if (old('rating') == 2) selected @endif>{{ _('no') }}</option>
                            </select>
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Address (AR)') }} *</label>
                            <input type="text" name="designation[ar]" class="form-control" value="{{ old('designation[ar]') }}">
                        </div>
                    </div>

                    <div class="col-md-12">
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Address (EN)') }} *</label>
                            <input type="text" name="designation[en]" class="form-control" value="{{ old('designation[en]') }}">
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="" class="form-label">{{ __('Phone Numbers') }} *</label>
                    <textarea name="comment" class="form-control h_100 mb-2" cols="30" rows="10">{{ old('comment') }}</textarea>
                    <i class="text-secondary">{{ __('Separate each number with a (-) sign.') }}</i>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Photo') }} *</label>
                            <div><input type="file" name="photo"></div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-success mb-50 btn-common">{{ __('Submit') }}</button>
            </form>
        </div>
    </div>
@endsection
