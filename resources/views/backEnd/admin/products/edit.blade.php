@extends('backEnd.admin.layouts.master')

@section('title', 'Edit Product')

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
        .form-control, .select2-container .select2-selection--single {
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
        .select2-container .select2-selection--multiple {
            min-height: 38px !important;
            display: flex !important;
            align-items: center !important;
            flex-wrap: wrap !important;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice {
            background-color: #007bff !important;
            border: none !important;
            color: #fff !important;
            border-radius: 3px !important;
            padding: 1px 8px !important;
            margin: 2px !important;
            font-size: 12px;
        }
        .select2-container--default .select2-selection--multiple .select2-selection__choice__remove {
            color: #fff !important;
            margin-right: 4px !important;
            font-weight: bold !important;
            border: none !important;
        }
        .delete-media-btn {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 18px;
            height: 18px;
            background-color: red;
            color: #fff;
            border: none;
            border-radius: 50%;
            font-weight: bold;
            line-height: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 11;
        }
        .loading-overlay {
            display: none;
            position: absolute;
            inset: 0;
            background: rgba(0, 0, 0, 0.4);
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
            justify-content: center;
            align-items: center;
            border-radius: 4px;
            z-index: 10;
            transition: opacity 0.2s ease;
        }
        .loading-overlay.active {
            display: flex;
            opacity: 1;
        }
        .custom-spinner {
            width: 22px;
            height: 22px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-top: 3px solid #fff;
            border-radius: 50%;
            animation: spin 0.9s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .preview-img {
            max-height: 50px;
            border-radius: 4px;
            border: 1px solid #ddd;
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
                        <h4 class="mb-0">Edit Product</h4>
                    </div>

                    <a href="{{ route('admin.product') }}" class="btn btn-outline-danger btn-sm">
                        <i class="fa fa-arrow-left"></i>
                        Back
                    </a>
                </div>

                <form action="{{ Auth::guard('admin')->check() ? route('admin.product.update', $data->id) : (Auth::guard('manager')->check() ? route('manager.product.update', $data->id) : '') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <input type="hidden" name="thumb_old" value="{{ $data->thumb }}">
                    <input type="hidden" name="image_old" value="{{ $data->image }}">
                    <input type="hidden" name="gallery_images_old" value="{{ $data->gallery_images }}">

                    <div class="card">
                        <div class="card-body">
                            
                            {{-- ROW 1: Basic Info --}}
                            <div class="form-row">
                                <div class="form-group col-md-4 col-12">
                                    <label>Product Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" name="name" value="{{ $data->name }}" required>
                                    <input type="hidden" name="old_name" value="{{ $data->name }}">
                                    <input type="hidden" name="old_slug" value="{{ $data->slug }}">
                                </div>

                                <div class="form-group col-md-4 col-12">
                                    <label>SKU <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm" id="sku_e" name="sku" value="{{ $data->sku }}" required>
                                    <input type="hidden" id="sku_o" value="{{ $data->sku }}">
                                    <small id="error_msg" class="text-danger"></small>
                                </div>

                                <div class="form-group col-md-4 col-12">
                                    <label>Unit Name</label>
                                    <input type="text" class="form-control form-control-sm" name="unit_name" value="{{ $data->unit_name }}" placeholder="e.g. Kg, Pcs, Ltr">
                                </div>
                            </div>

                            {{-- ROW 2: Pricing, Stock & Status --}}
                            <div class="form-row">
                                <div class="form-group col-md-6 col-12">
                                    <label>Regular Price <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control form-control-sm auto-select-number" id="price" name="price" value="{{ $data->price }}" min="1" required>
                                </div>

                                <div class="form-group col-md-6 col-12">
                                    <label>Sale Price</label>
                                    <input type="number" class="form-control form-control-sm auto-select-number" id="sale_price" name="sale_price" value="{{ $data->sale_price ?? 0 }}">
                                </div>

                                <div class="form-group col-md-6 col-12">
                                    <label>Stock</label>
                                    <input type="number" class="form-control form-control-sm" name="stock" value="{{ $data->stock ?? 0 }}" min="0">
                                </div>

                                <div class="form-group col-md-6 col-12">
                                    <label>Stock Out</label>
                                    <input type="number" class="form-control form-control-sm" name="stock_out" value="{{ $data->stock_out ?? 0 }}" min="0">
                                </div>
                            </div>

                            {{-- ROW 3: Media & Video URL --}}
                            <div class="form-row">
                                <div class="form-group col-md-6 col-12">
                                    <label>Feature Image</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="image" name="image">
                                        <label class="custom-file-label" for="image">Choose image</label>
                                    </div>
                                    <div class="d-flex align-items-center">
                                        @if ($data->get_thumb)
                                            <div class="img-box position-relative mr-2 mb-1" id="media-{{ $data->get_thumb->id }}">
                                                <img src="{{ asset($data->get_thumb->file_url) }}" class="preview-img">
                                                <div class="loading-overlay"><div class="custom-spinner"></div></div>
                                                <button type="button" class="delete-media-btn" data-id="{{ $data->get_thumb->id }}" data-type="image" data-product="{{ $data->id }}">×</button>
                                            </div>
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group col-md-6 col-12">
                                    <label>Gallery Images</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" id="gallery_images" name="gallery_images[]" multiple>
                                        <label class="custom-file-label" for="gallery_images">Choose images</label>
                                    </div>
                                    <div class="d-flex align-items-center flex-wrap">
                                        @if ($data->get_gallery()->count() > 0)
                                            @foreach ($data->get_gallery() as $img)
                                                <div class="img-box position-relative mr-2 mb-1" id="media-{{ $img->id }}">
                                                    <img src="{{ asset($img->file_url) }}" class="preview-img">
                                                    <div class="loading-overlay"><div class="custom-spinner"></div></div>
                                                    <button type="button" class="delete-media-btn" data-id="{{ $img->id }}" data-type="gallery" data-product="{{ $data->id }}">×</button>
                                                </div>
                                            @endforeach
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group col-md-6 col-12">
                                    <label>Video URL</label>
                                    <input type="text" class="form-control form-control-sm" name="video_url" value="{{ $data->video_url }}">
                                </div>                                
                                <div class="form-group col-md-6 col-12">
                                    <label>Status</label>
                                    <select name="status" class="form-control select2">
                                        <option value="1" {{ $data->status == 1 ? 'selected' : '' }}>Published</option>
                                        <option value="0" {{ $data->status == 0 ? 'selected' : '' }}>Unpublished</option>
                                    </select>
                                </div>
                            </div>

                            {{-- ROW 4: Description --}}
                            <div class="form-group mb-3">
                                <label>Description</label>
                                <textarea name="description" class="summernote">{!! $data->description !!}</textarea>
                            </div>

                            {{-- SUBMIT --}}
                            <div class="text-right">
                                <button type="submit" class="btn btn-success px-4" id="form_update_btn">
                                    <i class="fa fa-save"></i> Update Product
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
            $('.select2').select2({
                width: '100%'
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
            $('#sku_e').on('keyup', function() {
                if ($('#sku_o').val() != $(this).val()) {
                    var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                        url: '{{ route('admin.product.sku_check') }}',
                        type: 'POST',
                        data: {
                            _token: CSRF_TOKEN,
                            sku: $(this).val()
                        },
                        success: function(data) {
                            if (data == 'found') {
                                $('#form_update_btn').prop('disabled', true);
                                $('#error_msg').text('SKU already exists!');
                            } else {
                                $('#form_update_btn').prop('disabled', false);
                                $('#error_msg').empty();
                            }
                        }
                    });
                } else {
                    $('#form_update_btn').prop('disabled', false);
                    $('#error_msg').empty();
                }
            });
        });
    </script>
    <script>
        $(document).on('click', '.delete-media-btn', function() {
            let btn = $(this);
            let mediaId = btn.data('id');
            let type = btn.data('type');
            let productId = btn.data('product');
            let box = btn.closest('.img-box');
            let overlay = box.find('.loading-overlay');

            if (!confirm("Are you sure you want to permanently delete this image?")) return;

            overlay.addClass('active');

            $.ajax({
                url: "{{ route('product.media.delete') }}",
                method: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    media_id: mediaId,
                    type: type,
                    product_id: productId
                },
                success: function(res) {
                    if (res.success) {
                        box.fadeOut(400, function() {
                            $(this).remove();
                        });
                    } else {
                        alert("Failed to delete image!");
                        overlay.removeClass('active');
                    }
                },
                error: function() {
                    alert("Server error!");
                    overlay.removeClass('active');
                }
            });
        });
    </script>
@endsection
