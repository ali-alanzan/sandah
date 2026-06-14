@extends('admin.layouts.master')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ __('Create Portfolio') }}</h1>
    <a href="{{ route('admin_portfolio_index') }}" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-bars"></i> {{ __('All Items') }}
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('admin_portfolio_store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Name (AR)') }} *</label>
                        <input type="text" name="name[ar]" class="form-control" value="">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Name (EN)') }} *</label>
                        <input type="text" name="name[en]" class="form-control" value="">
                    </div>
                </div>
            </div>
            <div class="mb-3">
                <label for="" class="form-label">{{ __('Description (AR)') }} * </label>
                <textarea name="description[ar]" class="form-control editor" cols="30" rows="10"></textarea>
            </div>

            <div class="mb-3">
                <label for="" class="form-label">{{ __('Description (en)') }} * </label>
                <textarea name="description[en]" class="form-control editor" cols="30" rows="10"></textarea>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('SubTitle (Ar)') }}</label>
                        <input type="text" name="date[ar]" class="form-control" value="">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('SubTitle (EN)') }}</label>
                        <input type="text" name="date[en]" class="form-control" value="">
                    </div>
                </div>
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