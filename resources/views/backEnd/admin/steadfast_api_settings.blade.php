@extends('backEnd.admin.layouts.master')

@section('title')
    Stead Fast API Settings
@endsection

@section('body')
    <div class="dashboard-wrapper">
        <div class="dashboard-ecommerce">
            <div class="container-fluid dashboard-content ">
                <!-- ============================================================== -->
                <!-- pageheader  -->
                <!-- ============================================================== -->
                {{-- HEADER --}}
                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div>
                        <h3 class="mb-0 page-title">Stead Fast API Settings</h3>
                        <small class="page-info">Manage all Stead Fast API settings from here</small>
                    </div>

                    {{-- <button class="btn btn-success btn-sm mb-3 add-btn">
                        <i class="fas fa-plus"></i> Add Setting
                    </button> --}}

                    {{-- <button class="btn btn-success btn-sm mb-3 add-btn">
                        <i class="fas fa-plus"></i> Add Theme
                    </button> --}}

                </div>
                <!-- ============================================================== -->
                <!-- end pageheader  -->
                <!-- ============================================================== -->
                <form action="{{ route('admin.settings.stead_fast.api.update') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="form-group">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="is_active" value="1"
                                                id="is_active" {{ $data && $data->is_active == 1 ? 'checked' : '' }}>
                                            <label class="form-check-label" for="is_active">
                                                Stead Fast API
                                            </label>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label for="api_key">API Key</label>
                                        <textarea name="api_key" id="api_key" class="form-control">{{ $data && $data->api_key ? $data->api_key : '' }}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="secret_key">Secret Key</label>
                                        <textarea name="secret_key" id="secret_key" class="form-control">{{ $data && $data->secret_key ? $data->secret_key : '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="btn btn-success mt-4">Update</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
