@extends('admin.layouts.master')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">{{ __('Edit Portfolio') }}</h1>
    <a href="{{ route('admin_portfolio_index') }}" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-bars"></i> {{ __('All Items') }}
    </a>
</div>

<div class="card shadow mb-4">
    <div class="card-body">
        <form action="{{ route('admin_portfolio_update',$portfolio->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Name (AR)') }} *</label>
                        <input type="text" name="name[ar]" class="form-control" value="{{ translateField($portfolio->name, 'ar') }}">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Name (EN)') }} *</label>
                        <input type="text" name="name[en]" class="form-control" value="{{ translateField($portfolio->name, 'en') }}">
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label for="" class="form-label">{{ __('Description (AR)') }} * </label>
                <textarea name="description[ar]" class="form-control editor" cols="30" rows="10">{{ translateField($portfolio->description, 'ar') }}</textarea>
            </div>

            <div class="mb-3">
                <label for="" class="form-label">{{ __('Description (en)') }} * </label>
                <textarea name="description[en]" class="form-control editor" cols="30" rows="10">{{ translateField($portfolio->description, 'en') }}</textarea>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('SubTitle (Ar)') }}</label>
                        <input type="text" name="date[ar]" class="form-control" value="{{ translateField($portfolio->date,'ar') }}">
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('SubTitle (EN)') }}</label>
                        <input type="text" name="date[en]" class="form-control" value="{{ translateField($portfolio->date,'en') }}">
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Existing Photo') }}</label>
                        <div class="photo-container">
                            <a href="{{ asset('uploads/'.$portfolio->photo) }}" class="magnific"><img src="{{ asset('uploads/'.$portfolio->photo) }}" alt=""></a>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Change Photo') }}</label>
                        <div><input type="file" name="photo"></div>
                    </div>
                </div>
                {{-- <div class="col-md-4">
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Existing Banner') }}</label>
                        <div class="photo-container">
                            <a href="{{ asset('uploads/'.$portfolio->banner) }}" class="magnific"><img src="{{ asset('uploads/'.$portfolio->banner) }}" alt=""></a>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">{{ __('Change Banner') }}</label>
                        <div><input type="file" name="banner"></div>
                    </div>
                </div> --}}
            </div>
            <button type="submit" class="btn btn-success mb-50 btn-common">{{ __('Update') }}</button>
                
        </form>
    </div>
</div>
@endsection