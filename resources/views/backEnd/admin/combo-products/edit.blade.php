@extends('backEnd.admin.layouts.master')

@section('title', 'Edit Combo Product')

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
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
        .table td, .table th {
            vertical-align: middle;
            padding: 8px;
            font-size: 13px;
        }
        .combo-price-input {
            min-height: 30px !important;
            height: 30px !important;
        }
        .preview-img {
            max-width: 60px;
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            border: 1px solid #e2e8f0;
            margin-top: 5px;
        }
    </style>
@endsection

@section('body')
    @php
        $selectedKeys = $data->productCombos->pluck('product_id')->toArray();
    @endphp

    <div class="dashboard-wrapper">
        <div class="dashboard-ecommerce">
            <div class="container-fluid dashboard-content">

                {{-- Header --}}
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h4 class="mb-0">Edit Combo Product</h4>
                    </div>

                    <a href="{{ route('admin.combo.index') }}" class="btn btn-outline-danger btn-sm">
                        <i class="fa fa-arrow-left"></i>
                        Back
                    </a>
                </div>

                <form action="{{ route('admin.combo.update', $data->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="card">
                        <div class="card-body">
                            
                            {{-- ROW 1: Basic Info --}}
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Product Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror" name="name" value="{{ old('name', $data->name) }}" required>
                                    @error('name')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label>SKU <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm @error('sku') is-invalid @enderror" id="sku" name="sku" value="{{ old('sku', $data->sku) }}" required>
                                    <small id="error_msg" class="text-danger"></small>
                                    @error('sku')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            {{-- ROW 2: Status & Image --}}
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label>Status</label>
                                    <select name="status" class="form-control select2">
                                        <option value="1" {{ old('status', $data->status) == 1 ? 'selected' : '' }}>Published</option>
                                        <option value="0" {{ old('status', $data->status) == 0 ? 'selected' : '' }}>Unpublished</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Feature Image</label>
                                    <div class="d-flex align-items-center">
                                        <div class="custom-file w-100 mr-3">
                                            <input type="file" class="custom-file-input @error('image') is-invalid @enderror" id="image" name="image">
                                            <label class="custom-file-label" for="image">Choose image</label>
                                        </div>
                                        @if($data->get_image)
                                            <img src="{{ asset($data->get_image->file_url) }}" class="preview-img" alt="Current Image">
                                        @endif
                                    </div>
                                    @error('image')<span class="invalid-feedback">{{ $message }}</span>@enderror
                                </div>
                            </div>

                            <hr class="mt-2 mb-3">

                            {{-- ROW 3: Combo Products Select --}}
                            <div class="form-group">
                                <label>Select Combo Products <span class="text-danger">*</span></label>
                                <select id="combo-products-select" class="form-control select2" multiple="multiple" required>
                                    @foreach($products as $p)
                                        <option value="{{ $p->id }}" 
                                                data-name="{{ $p->name }}" 
                                                data-sale-price="{{ $p->sale_price ?? $p->price }}" 
                                                data-price="{{ $p->price }}"
                                                {{ in_array($p->id, $selectedKeys) ? 'selected' : '' }}>
                                            {{ $p->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            {{-- ROW 4: Pricing Table --}}
                            <div class="table-responsive mb-3" id="combo-table-container" style="display: none;">
                                <table class="table table-bordered table-sm m-0">
                                    <thead class="bg-light">
                                        <tr>
                                            <th width="40%">Product Name</th>
                                            <th width="20%">Out Qty <span class="text-danger">*</span></th>
                                            <th width="20%">Regular Price <span class="text-danger">*</span></th>
                                            <th width="20%">Combo Price <span class="text-danger">*</span></th>
                                        </tr>
                                    </thead>
                                    <tbody id="combo-table-body">
                                        <!-- Dynamic Rows inserted here -->
                                    </tbody>
                                    <tfoot class="bg-light">
                                        <tr>
                                            <td colspan="2" class="text-right font-weight-bold">Totals</td>
                                            <td class="font-weight-bold text-primary" id="totals-sale-price">0.00</td>
                                            <td class="font-weight-bold text-success" id="totals-discount-price">0.00</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>

                            {{-- ROW 5: Description --}}
                            <div class="form-group mb-3">
                                <label>Description</label>
                                <textarea name="description" class="summernote">{{ old('description', $data->description) }}</textarea>
                            </div>

                            {{-- SUBMIT --}}
                            <div class="text-right">
                                <button type="submit" class="btn btn-success px-4" id="form_add_btn">
                                    <i class="fa fa-save"></i> Update Combo Product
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
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('backEnd/assets/vendor/summernote/js/summernote-bs4.js') }}"></script>

    <script>
        $(document).ready(function() {
            const originalSku = "{{ $data->sku }}";

            $('.summernote').summernote({
                height: 150
            });

            $('.select2').not('#combo-products-select').select2({
                width: '100%'
            });

            $('#combo-products-select').select2({
                placeholder: "Search and select products...",
                width: '100%'
            });

            // custom file input label
            $('.custom-file-input').on('change', function() {
                let fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').html(fileName || "Choose image");
            });
            // Pre-filled saved pricing values from database
            const dbPricing = {
                @foreach($data->productCombos as $comboItem)
                    "{{ $comboItem->product_id }}": {
                        salePrice: {{ $comboItem->sale_price }},
                        discountPrice: {{ $comboItem->discount_price ?? $comboItem->sale_price }},
                        outQty: {{ $comboItem->out_qty ?? 1 }}
                    },
                @endforeach
            };

            // SKU check
            $('#sku').on('keyup', function() {
                let sku = $(this).val();
                if (!sku || sku === originalSku) {
                    $('#error_msg').text('');
                    $('#form_add_btn').prop('disabled', false);
                    return;
                }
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

            // Dynamic items logic
            $('#combo-products-select').on('change', function() {
                const selectedOptions = $(this).find('option:selected');
                const tableBody = $('#combo-table-body');
                const container = $('#combo-table-container');

                // Read existing typed values from the table
                let currentSalePrices = {};
                let currentDiscountPrices = {};
                let currentQtys = {};
                
                tableBody.find('tr').each(function() {
                    const id = $(this).data('id');
                    currentSalePrices[id] = $(this).find('.combo-sale-price-input').val();
                    currentDiscountPrices[id] = $(this).find('.combo-discount-price-input').val();
                    currentQtys[id] = $(this).find('.combo-qty-input').val();
                });

                tableBody.empty();

                if (selectedOptions.length > 0) {
                    container.show();

                    selectedOptions.each(function() {
                        const option = $(this);
                        const id = option.val();
                        const name = option.data('name');
                        
                        // Default to standard product values if not in DB
                        const standardPrice = parseFloat(option.data('price')) || 0;
                        const standardSalePrice = parseFloat(option.data('sale-price')) || standardPrice;

                        // Priority: 1. User typed just now -> 2. Saved in DB -> 3. Standard Product Prices
                        let salePriceVal = standardPrice;
                        let discountPriceVal = standardSalePrice;
                        let qtyVal = 1;

                        if (currentSalePrices[id] !== undefined) {
                            salePriceVal = currentSalePrices[id];
                        } else if (dbPricing[id] !== undefined) {
                            salePriceVal = dbPricing[id].salePrice;
                        }

                        if (currentDiscountPrices[id] !== undefined) {
                            discountPriceVal = currentDiscountPrices[id];
                        } else if (dbPricing[id] !== undefined) {
                            discountPriceVal = dbPricing[id].discountPrice;
                        }

                        if (currentQtys[id] !== undefined) {
                            qtyVal = currentQtys[id];
                        } else if (dbPricing[id] !== undefined) {
                            qtyVal = dbPricing[id].outQty;
                        }

                        const row = `
                            <tr data-id="${id}">
                                <td>
                                    <strong>${name}</strong>
                                    <input type="hidden" name="product_ids[]" value="${id}">
                                </td>
                                <td>
                                    <input type="number" 
                                           name="out_qty[${id}]" 
                                           class="form-control form-control-sm combo-qty-input" 
                                           value="${parseInt(qtyVal) || 1}" 
                                           min="1" 
                                           data-id="${id}"
                                           required>
                                </td>
                                <td>
                                    <input type="number" 
                                           step="0.01" 
                                           name="combo_sale_price[${id}]" 
                                           class="form-control form-control-sm combo-price-input combo-sale-price-input" 
                                           value="${parseFloat(salePriceVal).toFixed(2)}" 
                                           min="0" 
                                           data-id="${id}"
                                           required>
                                </td>
                                <td>
                                    <input type="number" 
                                           step="0.01" 
                                           name="combo_discount_price[${id}]" 
                                           class="form-control form-control-sm combo-price-input combo-discount-price-input" 
                                           value="${parseFloat(discountPriceVal).toFixed(2)}" 
                                           min="0" 
                                           data-id="${id}"
                                           required>
                                </td>
                            </tr>
                        `;
                        tableBody.append(row);
                    });

                    calculateTotals();
                } else {
                    container.hide();
                    $('#totals-sale-price').text('0.00');
                    $('#totals-discount-price').text('0.00');
                }
            });

            // Trigger selection logic on page load
            $('#combo-products-select').trigger('change');

            // Live recalculate on inputs
            $(document).on('input', '.combo-sale-price-input, .combo-discount-price-input', function() {
                calculateTotals();
            });

            function calculateTotals() {
                let totalSale = 0;
                let totalDiscount = 0;

                $('.combo-sale-price-input').each(function() {
                    totalSale += (parseFloat($(this).val()) || 0);
                });

                $('.combo-discount-price-input').each(function() {
                    totalDiscount += (parseFloat($(this).val()) || 0);
                });

                $('#totals-sale-price').text(totalSale.toFixed(2));
                $('#totals-discount-price').text(totalDiscount.toFixed(2));
            }
        });
    </script>
@endsection
