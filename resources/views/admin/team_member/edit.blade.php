@extends('admin.layouts.master')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ __('Edit Team Member') }}</h1>
        <a href="{{ route('admin_team_member_index') }}" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i
                class="fas fa-bars"></i> {{ __('All Items') }}
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <form action="{{ route('admin_team_member_update', $team_member->id) }}" method="post"
                enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Name (AR)') }} *</label>
                            <input type="text" name="name[ar]" class="form-control"
                                value="{{ translateField($team_member->name, 'ar') }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Name (EN)') }} *</label>
                            <input type="text" name="name[en]" class="form-control"
                                value="{{ translateField($team_member->name, 'en') }}">
                        </div>
                    </div>

                    {{-- <div class="col-md-4">
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Slug') }}*</label>
                            <input type="text" name="slug" class="form-control" value="{{ $team_member->slug }}">
                        </div>
                    </div> --}}
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Designation (AR)') }} *</label>
                            <input type="text" name="designation[ar]" class="form-control"
                                value="{{ translateField($team_member->designation, 'ar') }}">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Designation (EN)') }} *</label>
                            <input type="text" name="designation[en]" class="form-control"
                                value="{{ translateField($team_member->designation, 'en') }}">
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Existing Photo') }}</label>
                            <div class="photo-container">
                                <a href="{{ asset('uploads/' . $team_member->photo) }}" class="magnific"><img
                                        src="{{ asset('uploads/' . $team_member->photo) }}" alt=""></a>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="" class="form-label">{{ __('Change Photo') }}</label>
                            <div><input type="file" name="photo"></div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-success mb-50 btn-common">{{ __('Update') }}</button>
            </form>
        </div>
    </div>
@endsection
