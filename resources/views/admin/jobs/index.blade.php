@extends('admin.layouts.master')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">{{ __('Jobs Requests') }}</h1>
        {{-- <a href="{{ route('admin_faq_create') }}" class="d-none d-sm-inline-block btn btn-primary shadow-sm"><i class="fas fa-plus"></i> {{ __('Add Item') }}
    </a> --}}
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-sm" id="dtable">
                    <thead>
                        <tr>
                            <th>{{ __('SL') }}</th>
                            <th>{{ __('Name') }}</th>
                            <th>{{ __('Phone Number') }}</th>
                            <th>{{ __('Branch') }}</th>
                            <th>{{ __('Branch Info') }}</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($jobs as $index => $item)
                            @php
                                $branch = explode('- (', $item->branch);
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->phone }}</td>
                                <td>{{ isset($branch[0]) ? $branch[0] : '-' }}</td>
                                <td>{{ isset($branch[1]) ? trim($branch[1], ')') : '-' }}</td>
                                <td>
                                    <a href="#" class="btn btn-sm btn-success" data-bs-toggle="modal"
                                        data-bs-target="#view-{{ $index }}">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>

                            <div class="modal" id="view-{{ $index }}">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">

                                        <!-- Modal Header -->
                                        <div class="modal-header">
                                            <h4 class="modal-title">
                                                {{ __('Apply From') }}

                                                <span class="text-primary">{{ $item->name }}</span>
                                            </h4>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>

                                        <!-- Modal body -->
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-lg-6">
                                                    <div class="mb-3">
                                                        <label class="fw-bold mb-2" for="">{{ __('Name') }}</label>
                                                        <input class="form-control border border-light rounded-4" type="text" value="{{ $item->name }}" disabled />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="mb-3">
                                                        <label class="fw-bold mb-2" for="">{{ __('Phone Number') }}</label>
                                                        <input class="form-control border border-light rounded-4" value="{{ $item->phone }}" type="text" disabled />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="mb-3">
                                                        <label class="fw-bold mb-2" for="">{{ __('Email') }}</label>
                                                        <input class="form-control border border-light rounded-4" value="{{ $item->email }}" type="text" disabled />
                                                    </div>
                                                </div>
                                                <div class="col-lg-6">
                                                    <div class="mb-3">
                                                        <label class="fw-bold mb-2" for="">{{ __('Branch') }}</label>
                                                        <input class="form-control border border-light rounded-4" value="{{ isset($branch[0]) ? $branch[0] : '-' }}" disabled />
                                                    </div>
                                                </div>
                                                <div class="col-lg-12">
                                                    <div class="mb-3">
                                                        <label class="fw-bold mb-2" for="">{{ __('Branch Info') }}</label>
                                                        <input class="form-control border border-light rounded-4" value="{{ isset($branch[1]) ? trim($branch[1], ')') : '-' }}" disabled />
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Modal footer -->
                                        {{-- <div class="modal-footer">
                                            <button type="button" class="btn btn-danger"
                                                data-bs-dismiss="modal">Close</button>
                                        </div> --}}

                                    </div>
                                </div>
                            </div>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
