@extends('backEnd.admin.layouts.master')

@section('title', 'Edit Product Package')

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .card {
            border: none;
            border-radius: 10px;
        }

        .card-header {
            background: #fff;
            border-bottom: 1px solid #eee;
            padding: 15px 20px;
        }

        .card-body {
            padding: 20px;
        }

        .form-control {
            border-radius: 6px;
            min-height: 40px;
        }

        .btn {
            border-radius: 6px;
        }

        .select2-container .select2-selection--single {
            height: 40px !important;
            border: 1px solid #ced4da;
            border-radius: 6px;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 40px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 40px !important;
        }

        .package-row {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 12px;
            position: relative;
            transition: all 0.2s ease-in-out;
        }

        .package-row:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
            border-color: #ced4da;
        }
    </style>
@endsection

@section('body')
    <div class="dashboard-wrapper">
        <div class="dashboard-ecommerce">
            <div class="container-fluid dashboard-content">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="mb-0">Edit Product Package</h3>
                        <small class="text-muted">Update the package multiplier and pricing</small>
                    </div>

                    <a href="{{ route('admin.package.index') }}" class="btn btn-outline-danger btn-sm">
                        <i class="fa fa-arrow-left"></i> Back
                    </a>
                </div>

                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="card">
                            <div class="card-body">
                                <form action="{{ route('admin.package.update', $data->id) }}" method="POST">
                                    @csrf

                                    <div class="form-row align-items-end mb-4">
                                        <div class="form-group col-md-8 col-12 mb-md-0">
                                            <label class="font-weight-bold">Product <span class="text-danger">*</span></label>
                                            <select name="product_id" id="product-select" class="form-control select2" required>
                                                <option value="">Select Product</option>
                                                @foreach ($products as $product)
                                                    <option value="{{ $product->id }}"
                                                        {{ old('product_id', $data->product_id) == $product->id ? 'selected' : '' }}>
                                                        {{ $product->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>

                                        <div class="form-group col-md-4 col-12 text-right mb-md-0">
                                            <button type="button" id="add-package-row" class="btn btn-outline-primary">
                                                <i class="fa fa-plus"></i> Add More Package
                                            </button>
                                        </div>
                                    </div>

                                    <div id="package-rows">
                                        @forelse ($packages as $pkg)
                                            <div class="package-row">
                                                <input type="hidden" name="package_id[]" value="{{ $pkg->id }}">
                                                <div class="form-row align-items-end">
                                                    <div class="form-group col-md-3 col-12 mb-2 mb-md-0">
                                                        <label class="font-weight-bold mb-1">Package Name <span class="text-danger">*</span></label>
                                                        <input type="text" name="name[]" class="form-control form-control-sm"
                                                            value="{{ old('name.' . $loop->index, $pkg->name) }}"
                                                            placeholder="1KG, 3KG, 5KG, 2 Pcs" required>
                                                    </div>

                                                    <div class="form-group col-md-2 col-12 mb-2 mb-md-0">
                                                        <label class="font-weight-bold mb-1">Regular Price *</label>
                                                        <input type="number" step="0.01" min="0" name="price[]"
                                                            class="form-control form-control-sm"
                                                            value="{{ old('price.' . $loop->index, $pkg->price) }}"
                                                            required>
                                                    </div>

                                                    <div class="form-group col-md-2 col-12 mb-2 mb-md-0">
                                                        <label class="font-weight-bold mb-1">Sale Price</label>
                                                        <input type="number" step="0.01" min="0"
                                                            name="sale_price[]" class="form-control form-control-sm"
                                                            value="{{ old('sale_price.' . $loop->index, $pkg->sale_price) }}">
                                                    </div>

                                                    <div class="form-group col-md-2 col-12 mb-2 mb-md-0">
                                                        <label class="font-weight-bold mb-1">Out Qty *</label>
                                                        <input type="number" min="1" name="out_qty[]"
                                                            class="form-control form-control-sm"
                                                            value="{{ old('out_qty.' . $loop->index, $pkg->out_qty) }}"
                                                            required>
                                                    </div>

                                                    <div class="form-group col-md-2 col-12 mb-2 mb-md-0">
                                                        <label class="font-weight-bold mb-1">Status</label>
                                                        <select name="status[]" class="form-control form-control-sm">
                                                            <option value="1"
                                                                {{ old('status.' . $loop->index, $pkg->status) == 1 ? 'selected' : '' }}>
                                                                Published
                                                            </option>
                                                            <option value="0"
                                                                {{ (string) old('status.' . $loop->index, $pkg->status) === '0' ? 'selected' : '' }}>
                                                                Unpublish
                                                            </option>
                                                        </select>
                                                    </div>

                                                    <div class="form-group col-md-1 col-12 text-center mb-0 mt-md-3">
                                                        <button type="button" class="btn btn-sm btn-danger remove-row" style="padding: 6px 12px;">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="package-row">
                                                <input type="hidden" name="package_id[]" value="">
                                                <div class="form-row align-items-end">
                                                    <div class="form-group col-md-3 col-12 mb-2 mb-md-0">
                                                        <label class="font-weight-bold mb-1">Package Name <span class="text-danger">*</span></label>
                                                        <input type="text" name="name[]" class="form-control form-control-sm"
                                                            value="{{ old('name.0') }}" placeholder="1KG, 3KG, 5KG, 2 Pcs" required>
                                                    </div>

                                                    <div class="form-group col-md-2 col-12 mb-2 mb-md-0">
                                                        <label class="font-weight-bold mb-1">Regular Price *</label>
                                                        <input type="number" step="0.01" min="0" name="price[]"
                                                            class="form-control form-control-sm" value="{{ old('price.0', 0) }}" required>
                                                    </div>

                                                    <div class="form-group col-md-2 col-12 mb-2 mb-md-0">
                                                        <label class="font-weight-bold mb-1">Sale Price</label>
                                                        <input type="number" step="0.01" min="0"
                                                            name="sale_price[]" class="form-control form-control-sm"
                                                            value="{{ old('sale_price.0') }}">
                                                    </div>

                                                    <div class="form-group col-md-2 col-12 mb-2 mb-md-0">
                                                        <label class="font-weight-bold mb-1">Out Qty *</label>
                                                        <input type="number" min="1" name="out_qty[]"
                                                            class="form-control form-control-sm" value="{{ old('out_qty.0', 1) }}"
                                                            required>
                                                    </div>

                                                    <div class="form-group col-md-2 col-12 mb-2 mb-md-0">
                                                        <label class="font-weight-bold mb-1">Status</label>
                                                        <select name="status[]" class="form-control form-control-sm">
                                                            <option value="1"
                                                                {{ old('status.0', 1) == 1 ? 'selected' : '' }}>Published
                                                            </option>
                                                            <option value="0"
                                                                {{ old('status.0') === '0' ? 'selected' : '' }}>Unpublish
                                                            </option>
                                                        </select>
                                                    </div>

                                                    <div class="form-group col-md-1 col-12 text-center mb-0 mt-md-3">
                                                        <button type="button" class="btn btn-sm btn-danger remove-row" style="padding: 6px 12px;">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforelse
                                    </div>

                                    <div class="form-group mb-0 mt-4 border-top pt-3 text-right">
                                        <a href="{{ route('admin.package.index') }}" class="btn btn-outline-secondary mr-2">Cancel</a>
                                        <button type="submit" class="btn btn-success px-4">Update Packages</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script>
        $(document).ready(function() {
            // Init select2
            $('#product-select').select2({
                placeholder: "Search & Select Product...",
                width: '100%'
            });

            function makeRowHtml() {
                return `
                <div class="package-row">
                    <input type="hidden" name="package_id[]" value="">
                    <div class="form-row align-items-end">
                        <div class="form-group col-md-3 col-12 mb-2 mb-md-0">
                            <label class="font-weight-bold mb-1">Package Name <span class="text-danger">*</span></label>
                            <input type="text" name="name[]" class="form-control form-control-sm" placeholder="1KG, 3KG, 5KG, 2 Pcs" required>
                        </div>

                        <div class="form-group col-md-2 col-12 mb-2 mb-md-0">
                            <label class="font-weight-bold mb-1">Regular Price *</label>
                            <input type="number" step="0.01" min="0" name="price[]" class="form-control form-control-sm" value="0" required>
                        </div>

                        <div class="form-group col-md-2 col-12 mb-2 mb-md-0">
                            <label class="font-weight-bold mb-1">Sale Price</label>
                            <input type="number" step="0.01" min="0" name="sale_price[]" class="form-control form-control-sm">
                        </div>

                        <div class="form-group col-md-2 col-12 mb-2 mb-md-0">
                            <label class="font-weight-bold mb-1">Out Qty *</label>
                            <input type="number" min="1" name="out_qty[]" class="form-control form-control-sm" value="1" required>
                        </div>

                        <div class="form-group col-md-2 col-12 mb-2 mb-md-0">
                            <label class="font-weight-bold mb-1">Status</label>
                            <select name="status[]" class="form-control form-control-sm">
                                <option value="1">Published</option>
                                <option value="0">Unpublish</option>
                            </select>
                        </div>

                        <div class="form-group col-md-1 col-12 text-center mb-0 mt-md-3">
                            <button type="button" class="btn btn-sm btn-danger remove-row" style="padding: 6px 12px;">
                                <i class="fa fa-trash"></i>
                            </button>
                        </div>
                    </div>
                </div>`;
            }

            $('#add-package-row').click(function() {
                $('#package-rows').append(makeRowHtml());
            });

            $(document).on('click', '.remove-row', function() {
                const rows = $('.package-row');
                if(rows.length > 1) {
                    $(this).closest('.package-row').remove();
                } else {
                    alert('You must have at least one package row.');
                }
            });
        });
    </script>
@endsection
