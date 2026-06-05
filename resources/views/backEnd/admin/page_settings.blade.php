@extends('backEnd.admin.layouts.master')

@section('title')
    Page Settings
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backEnd/assets/vendor/summernote/css/summernote-bs4.css') }}">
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
                        <h3 class="mb-0 page-title">Page Settings</h3>
                        <small class="page-info">Manage all page settings from here</small>
                    </div>

                </div>
                <!-- ============================================================== -->
                <!-- end pageheader  -->
                <!-- ============================================================== -->
                <form action="{{ route('admin.settings.page.update') }}" method="post">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="form-group">
                                        <label for="about_us">About Us</label>
                                        <textarea name="about_us" id="about_us" class="summernote" rows="15">{!! $data->about_us !!}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="delivery_policy">Delivery Policy</label>
                                        <textarea name="delivery_policy" id="delivery_policy" class="summernote">{!! $data->delivery_policy !!}</textarea>
                                    </div>

                                    <div class="form-group">
                                        <label for="return_policy">Return Policy</label>
                                        <textarea name="return_policy" id="return_policy" class="summernote">{!! $data->return_policy !!}</textarea>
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


@section('js')
    <script src="{{ asset('backEnd/assets/vendor/summernote/js/summernote-bs4.js') }}"></script>
    <script>
        $('.summernote').summernote({
            height: 150
        });
    </script>
@endsection
