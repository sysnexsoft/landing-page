@extends('backEnd.admin.layouts.master')

@section('title', 'Create Product')

@section('css')
    <link rel="stylesheet" href="{{ asset('backEnd/assets/vendor/summernote/css/summernote-bs4.css') }}">
    <style>
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }
        .card-header {
            background: #fff;
            border-bottom: 1px solid #eee;
            padding: 10px 15px;
        }
        .card-body {
            padding: 15px;
        }
        .form-control {
            border-radius: 4px;
            min-height: 38px !important;
            padding: 5px 10px !important;
        }
        .form-group {
            margin-bottom: 12px;
        }
        .form-group label {
            margin-bottom: 4px;
            font-size: 13px;
            font-weight: 600;
        }
        textarea.form-control {
            min-height: auto;
        }
        .btn {
            border-radius: 4px;
        }
        .custom-file-label {
            height: 38px;
            padding-top: 8px;
            border-radius: 4px;
        }
        .custom-file-input {
            height: 38px;
        }
        .custom-file-label::after {
            height: 36px;
            padding-top: 8px;
        }
    </style>
@endsection

@section('body')
    <div class="dashboard-wrapper">
        <div class="dashboard-ecommerce">
            <div class="container-fluid dashboard-content">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-0">Create Product</h4>
                    </div>

                    <a href="{{ route('admin.product') }}" class="btn btn-outline-danger btn-sm">
                        <i class="fa fa-arrow-left"></i>
                        Back
                    </a>
                </div>

                <form action="{{ Auth::guard('admin')->check() ? route('admin.product.store') : route('manager.product.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="card">
                        <div class="card-body">
                            
                            {{-- ROW 1: Basic Info --}}
                            <div class="form-row">
                                <div class="form-group col-md-4 col-12">
                                    <label>Product Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" name="name" required>
                                </div>

                                <div class="form-group col-md-4 col-12">
                                    <label>SKU <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" id="sku" name="sku" required>
                                    <small id="error_msg" class="text-danger"></small>
                                </div>

                                <div class="form-group col-md-4 col-12">
                                    <label>Unit Name</label>
                                    <input type="text" class="form-control form-control-sm" name="unit_name" placeholder="e.g. Kg, Pcs, Ltr">
                                </div>
                            </div>

                            {{-- ROW 2: Pricing & Stock --}}
                            <div class="form-row">
                                <div class="form-group col-md-6 col-12">
                                    <label>Regular Price <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control form-control-sm auto-select-number" id="price" name="price" value="0" min="1" required>
                                </div>

                                <div class="form-group col-md-6 col-12">
                                    <label>Sale Price</label>
                                    <input type="number" class="form-control form-control-sm auto-select-number" id="sale_price" name="sale_price" value="0">
                                </div>

                                <div class="form-group col-md-6 col-12">
                                    <label>Stock</label>
                                    <input type="number" class="form-control form-control-sm" name="stock" value="0" min="0">
                                </div>

                                <div class="form-group col-md-6 col-12">
                                    <label>Stock Out</label>
                                    <input type="number" class="form-control form-control-sm" name="stock_out" value="0" min="0">
                                </div>
                            </div>

                            {{-- ROW 3: Media & Video --}}
                            <div class="form-row">
                                <div class="form-group col-md-6 col-12">
                                    <label>Feature Image</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="image" name="image">
                                        <label class="custom-file-label" for="image">Choose image</label>
                                    </div>
                                </div>

                                <div class="form-group col-md-6 col-12">
                                    <label>Gallery Images</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="gallery_image" name="gallery_image[]" multiple>
                                        <label class="custom-file-label" for="gallery_image">Choose images</label>
                                    </div>
                                </div>

                                <div class="form-group col-md-6 col-12">
                                    <label>Video URL</label>
                                    <input type="text" class="form-control form-control-sm" name="video_url">
                                </div>

                                <div class="form-group col-md-6 col-12">
                                    <label>Status</label>
                                    <select name="status" class="form-control">
                                        <option value="1">Published</option>
                                        <option value="0">Unpublished</option>
                                    </select>
                                </div>
                            </div>

                            {{-- ROW 4: Description --}}
                            <div class="form-group mb-3">
                                <label>Description</label>
                                <textarea name="description" class="summernote"></textarea>
                            </div>

                            {{-- SUBMIT --}}
                            <div class="text-right">
                                <button type="submit" class="btn btn-success px-4" id="form_add_btn">
                                    <i class="fa fa-save"></i> Create Product
                                </button>
                            </div>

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
        $(document).ready(function() {
            $('.summernote').summernote({
                height: 150
            });

            // custom file input label
            $('.custom-file-input').on('change', function() {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').html(fileName || "Choose file");
            });

            // auto select number
            $(document).on('click', '.auto-select-number', function() {
                if ($(this).val() <= 0) {
                    $(this).select();
                }
            });

            // SKU check
            $('#sku').on('keyup', function() {
                let sku = $(this).val();
                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: '{{ route('admin.product.sku_check') }}',
                    type: 'POST',
                    data: {
                        _token: CSRF_TOKEN,
                        sku: sku
                    },
                    success: function(data) {
                        if (data == 'found') {
                            $('#form_add_btn').prop('disabled', true);
                            $('#error_msg').text('SKU already exists');
                        } else {
                            $('#form_add_btn').prop('disabled', false);
                            $('#error_msg').html('');
                        }
                    }
                });
            });
        });
    </script>
@endsection
