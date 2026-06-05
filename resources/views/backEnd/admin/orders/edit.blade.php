@extends('backEnd.admin.layouts.master')

@section('title')
    Edit Order
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('/') }}backEnd/assets/vendor/datetimepicker/bootstrap-datetimepicker.min.css">
@endsection
@section('body')
    <div class="dashboard-wrapper">
        <div class="dashboard-ecommerce">
            <div class="container-fluid dashboard-content ">
                <!-- ============================================================== -->
                <!-- pageheader  -->
                <!-- ============================================================== -->
                <div class="row">
                    <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 col-12">
                        <div class="page-header">
                            <h2 class="pageheader-title">Edit Order</h2>
                            <div class="page-breadcrumb">
                                <nav aria-label="breadcrumb">
                                    <ol class="breadcrumb">
                                        <li class="breadcrumb-item"><a
                                                href="{{ Auth::guard('admin')->check() ? route('admin.home') : (Auth::guard('manager')->check() ? route('manager.home') : (Auth::guard('employee')->check() ? route('employee.home') : '')) }}"
                                                class="breadcrumb-link">Home</a></li>
                                        <li class="breadcrumb-item active" aria-current="page">Edit Order</li>
                                    </ol>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- ============================================================== -->
                <!-- end pageheader  -->
                <!-- ============================================================== -->

                <div class="row mb-2">
                    <div class="col-12">
                        <a href="{{ Auth::guard('admin')->check() ? route('admin.orders') : (Auth::guard('manager')->check() ? route('manager.orders') : (Auth::guard('employee')->check() ? route('employee.orders') : '')) }}"
                            class="btn btn-danger btn-sm">
                            <i class="fa fa-angle-double-left"></i>
                            Back
                        </a>
                    </div>
                </div>
                <form
                    action="{{ Auth::guard('admin')->check() ? route('admin.orders.update', $data->id) : (Auth::guard('manager')->check() ? route('manager.orders.update', $data->id) : (Auth::guard('employee')->check() ? route('employee.orders.update', $data->id) : '')) }}"
                    method="post">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 col-12">
                            <div class="card">
                                <h4 class="card-header">Customer Info</h4>
                                <div class="card-body">
                                    <div class="form-row">
                                        <div class="form-group col-md-6 col-12">
                                            <label for="order_date">Order Date <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control datetimepicker" id="order_date"
                                                name="order_date"
                                                value="{{ date('d-m-Y', strtotime($data->order_date)) ?? null }}" required>
                                        </div>

                                        <div class="form-group col-md-6 col-12">
                                            <label for="invoice_id">Invoice ID <span class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="invoice_id" name="invoice_id"
                                                value="{{ $data->invoice_id ?? null }}" readonly required>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-md-6 col-12">
                                            <label for="customer_name">Customer Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="customer_name"
                                                name="customer_name" value="{{ $data->customer_name ?? null }}" required>
                                        </div>

                                        <div class="form-group col-md-6 col-12">
                                            <label for="customer_phone">Customer Phone <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="customer_phone"
                                                name="customer_phone" value="{{ $data->customer_phone ?? null }}" required>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-12">
                                            <label for="customer_address">Customer Address <span
                                                    class="text-danger">*</span></label>
                                            <textarea name="customer_address" id="customer_address" class="form-control" required>{{ $data->customer_address ?? null }}</textarea>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-12">
                                            <label for="courier_id">Courier Name</label>
                                            <select name="courier_id" id="courier_id" class="form-control select2">
                                                <option value="">Select A Courier</option>
                                                @foreach ($courier as $key => $item)
                                                    <option value="{{ $key }}"
                                                        {{ $data->courier_id == $key ? 'selected' : '' }}>
                                                        {{ $item }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-12">
                                            <label for="city_id">City Name</label>
                                            <select name="courier_city_id" id="city_id" class="form-control select2">
                                                @foreach ($courier_city as $key => $city)
                                                    <option value="{{ $key }}"
                                                        {{ $data->city_id == $key ? 'selected' : '' }}>{{ $city }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-12">
                                            <label for="zone_id">Zone Name</label>
                                            <select name="courier_zone_id" id="zone_id" class="form-control select2">
                                                @foreach ($courier_zone as $key => $zone)
                                                    <option value="{{ $key }}"
                                                        {{ $data->zone_id == $key ? 'selected' : '' }}>{{ $zone }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col">
                                            <label for="zone_id">Status</label>
                                            <select name="status" id="status" class="form-control" required>
                                                <option value="">Select Status</option>
                                                <option value="3" {{ $data->status == 3 ? 'selected' : '' }}>Pre Order
                                                </option>
                                                <option value="6" {{ $data->status == 6 ? 'selected' : '' }}>Pending
                                                </option>
                                                <option value="2" {{ $data->status == 2 ? 'selected' : '' }}>
                                                    Confirmed</option>
                                                <option value="0" {{ $data->status == 0 ? 'selected' : '' }}>Hold
                                                </option>
                                                <option value="7" {{ $data->status == 7 ? 'selected' : '' }}>Printed
                                                </option>
                                                <option value="8" {{ $data->status == 8 ? 'selected' : '' }}>On
                                                    Delivery</option>
                                                <option value="9" {{ $data->status == 9 ? 'selected' : '' }}>Excel
                                                </option>
                                                <option value="1" {{ $data->status == 1 ? 'selected' : '' }}>
                                                    Delivered</option>
                                                <option value="4" {{ $data->status == 4 ? 'selected' : '' }}>
                                                    Cancelled</option>
                                                <option value="10" {{ $data->status == 10 ? 'selected' : '' }}>Bkash
                                                </option>
                                                <option value="5" {{ $data->status == 5 ? 'selected' : '' }}>Returned
                                                </option>
                                            </select>
                                        </div>

                                        <div class="form-group col">
                                            <label for="source">Source <span class="text-danger">*</span> </label>
                                            <select name="source" id="source" class="form-control" required>
                                                @if ($data->source == 'direct')
                                                    <option {{ $data->source == 'direct' ? 'selected' : '' }}
                                                        {{ $data->source == 'direct' ? 'disabled' : '' }} value="direct">
                                                        Direct
                                                    </option>
                                                @elseif($data->source == 'incomplete')
                                                    <option {{ $data->source == 'incomplete' ? 'selected' : '' }}
                                                        {{ $data->source == 'incomplete' ? 'disabled' : '' }}
                                                        value="incomplete">
                                                        Incomplete
                                                    </option>
                                                @else
                                                    <option value="">Select Source</option>
                                                    <option {{ $data->source == 'call' ? 'selected' : '' }} value="call">Call</option>
                                                    <option {{ $data->source == 'whatsapp' ? 'selected' : '' }} value="whatsapp">Whatsapp</option>
                                                    <option {{ $data->source == 'page' ? 'selected' : '' }} value="page">Page</option>
                                                    <option {{ $data->source == 'instagram' ? 'selected' : '' }} value="instagram">Instagram</option>
                                                    <option {{ $data->source == 'office sale' ? 'selected' : '' }} value="office sale">Office Sale</option>
                                                    <option {{ $data->source == 'lp' ? 'selected' : '' }} value="lp">Landing Page</option>
                                                @endif
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6 col-12">
                            <div class="card">
                                <h4 class="card-header">Product Info</h4>
                                <div class="card-body">
                                    <div class="table-responsive mb-3">
                                        <table class="table table-bordered text-center">
                                            <thead>
                                                <tr>
                                                    <th class="text-left">SKU</th>
                                                    <th class="text-left">Product Name</th>
                                                    <th>Qty</th>
                                                    <th>Price</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody id="prod_row">
                                                @php
                                                    $renderedPackages = [];
                                                @endphp
                                                @foreach ($data->get_products as $key => $item)
                                                    @if (isset($item->get_product))
                                                        @php
                                                            $pType = 'normal';
                                                            $packageName = '';
                                                            $packageId = '';
                                                            $outQty = 1;
                                                            if (is_array($item->variants)) {
                                                                $pType = $item->variants['type'] ?? 'normal';
                                                                $packageName = $item->variants['package_name'] ?? '';
                                                                $packageId = $item->variants['package_id'] ?? '';
                                                                $outQty = $item->variants['amount'] ?? 1;
                                                            }

                                                            $trClass = '';
                                                            $trAttributes = '';
                                                            if ($pType === 'package') {
                                                                $trAttributes = 'data-product-id="' . $item->product_id . '" data-package-id="' . $packageId . '" data-package-name="' . $packageName . '"';
                                                                if (in_array($item->product_id, $renderedPackages)) {
                                                                    $trClass = 'd-none grouped-package-row package-order-row';
                                                                } else {
                                                                    $trClass = 'package-order-row';
                                                                    $renderedPackages[] = $item->product_id;
                                                                }
                                                            }
                                                        @endphp
                                                        <tr class="{{ $trClass }}" {!! $trAttributes !!}>
                                                            <input type="hidden" name="product_id[]" class="product_id" value="{{ $item->product_id }}">
                                                            <input type="hidden" name="product_sku[]" class="product_sku" value="{{ $item->product_sku }}">
                                                            <input type="hidden" name="product_type[]" class="product_type" value="{{ $pType }}">
                                                            <input type="hidden" name="package_id[]" class="package_id" value="{{ $packageId }}">

                                                            <td class="text-left sku">
                                                                <span class="sku-name">{{ $item->product_sku }}</span>
                                                            </td>
                                                            <td class="text-left">
                                                                {{ \Illuminate\Support\Str::limit($item->get_product->name, 45) }}
                                                                @if ($pType === 'package' && $packageName)
                                                                    <span class="package-label d-none">{{ $packageName }}</span>
                                                                    <div class="package-lines mt-1"></div>
                                                                    <button type="button" class="btn btn-xs btn-info edit_package_btn" data-product-id="{{ $item->product_id }}" data-package-id="{{ $packageId }}" style="padding: 0px 6px; font-size: 11px; margin-left: 5px; cursor: pointer;">Edit</button>
                                                                @elseif ($pType === 'combo')
                                                                    <br><small class="text-info"><b>Combo Product</b></small>
                                                                @elseif ($pType === 'variant')
                                                                    <br>
                                                                    @foreach ($item->get_product->get_choice_attributes as $attrKey => $item2)
                                                                        @php
                                                                            $attrTitle = $item2->get_attribute->title;
                                                                            $selectedValue = $item->variants[$attrTitle] ?? null;
                                                                        @endphp
                                                                        <small><b>{{ ucfirst($attrTitle) }}:</b></small><br>
                                                                        @foreach ($item2->get_choice_attribute_items as $optKey => $value)
                                                                            <input type="radio"
                                                                                name="attribute_choice[{{ $item->product_sku }}][{{ $attrTitle }}]"
                                                                                class="attr_checkbox"
                                                                                value="{{ $value->attribute_item_name }}"
                                                                                {{ strtolower($selectedValue) == strtolower($value->attribute_item_name) ? 'checked' : '' }}
                                                                                id="attribute_choice_{{ $item->product_sku }}{{ $attrKey }}{{ $optKey }}"
                                                                                required>
                                                                            <label class="mb-0 small"
                                                                                for="attribute_choice_{{ $item->product_sku }}{{ $attrKey }}{{ $optKey }}">
                                                                                {{ $value->attribute_item_name }}
                                                                            </label>
                                                                        @endforeach
                                                                        <br>
                                                                    @endforeach
                                                                @endif
                                                            </td>
                                                            <td>
                                                                <input style="width: 60px;border: 1px solid #ddd;"
                                                                    min="1" type="number"
                                                                    class="form-control qty" name="qty[]"
                                                                    id="qty2" value="{{ $item->qty ?? 1 }}">
                                                                <input type="hidden" name="price[]" id="price"
                                                                    class="price" value="{{ $item->price }}">
                                                                <input type="hidden" name="total_price[]"
                                                                    class="total_price"
                                                                    value="{{ $item->price * ($item->qty ?? 1) }}">
                                                            </td>
                                                            <td class="total_price_display">
                                                                {{ number_format($item->price * ($item->qty ?? 1), 2) }}
                                                            </td>
                                                            <td><i class="fa fa-trash remove_btn text-danger"
                                                                    style="cursor: pointer"></i></td>
                                                        </tr>
                                                    @endif
                                                @endforeach

                                            </tbody>
                                            <tbody>
                                                <tr>
                                                    <td colspan="5">
                                                        <div class="form-row">
                                                            <div class="form-group col-12 text-left">
                                                                {{-- @dd($order_products); --}}
                                                                <select id="product" class="form-control select2">
                                                                    <option value="">Select A Product</option>
                                                                    @foreach ($products as $key => $item)
                                                                        <option value="{{ $item->id }}"
                                                                            data-variant="{{ $item->has_variant }}"
                                                                            data-combo="{{ $item->is_combo }}"
                                                                            data-packages-count="{{ $item->product_packages_count ?? 0 }}">
                                                                            {{ $item->name }}</option>
                                                                    @endforeach
                                                                </select>

                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>

                                    <div class="form-group row" style="padding: 6px 0;">

                                        <div class="form-group col-6 mb-0">
                                            <input type="text" class="form-control" id="memo_number"
                                                name="memo_number" value="{{ $data->memo_number ?? null }}"
                                                placeholder="Memo Number">
                                        </div>

                                        <label for="sub_total" class="col-md-2 col-form-label text-right">Sub
                                            Total</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" id="sub_total" name="sub_total"
                                                min="0" value="{{ $data->sub_total ?? 0 }}" readonly>
                                        </div>
                                    </div>

                                    <div class="form-group row" style="padding: 6px 0;">
                                        <label for="shipping_cost"
                                            class="offset-md-6 col-md-2 col-form-label text-right">Delivery</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" id="shipping_cost" min="0"
                                                name="shipping_cost" value="{{ $data->shipping_cost ?? 0 }}">
                                        </div>
                                    </div>

                                    <div class="form-group row" style="padding: 6px 0;">
                                        <label for="discount"
                                            class="offset-md-6 col-md-2 col-form-label text-right">Discount</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" id="discount" min="0"
                                                name="discount" value="{{ $data->discount ?? 0 }}">
                                        </div>
                                    </div>

                                    <div class="form-group row" style="padding: 6px 0;">
                                        <label for="total"
                                            class="offset-md-6 col-md-2 col-form-label text-right">Total</label>
                                        <div class="col-md-4">
                                            <input type="text" class="form-control" id="total" min="0"
                                                name="total" value="{{ $data->total ?? 0 }}" readonly>
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group col-12">
                                            <textarea name="order_note" id="order_note" class="form-control" placeholder="Order Note">{{ $data->order_note }}</textarea>
                                        </div>
                                        <div class="form-group col-12">
                                            <textarea name="staff_note" id="staff_note" class="form-control" placeholder="Staff Note">{{ $data->staff_note }}</textarea>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-12 text-center">
                                            <input type="submit" value="Update" class="btn btn-success w-100">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!-- Modal for Product Variant -->
    <div class="modal fade" id="productVariant" tabindex="-1" role="dialog" aria-labelledby="productVariantLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="productVariantLabel">Select Product Variant</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div id="variantOptions">
                        <!-- Variant options will be dynamically loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="saveVariantSelection">Add</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal for Product Package -->
    <div class="modal fade" id="productPackageModal" tabindex="-1" role="dialog" aria-labelledby="productPackageLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h6 class="modal-title" id="staticBackdropLabel3">
                        Select Product Package
                    </h6>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <div id="packageOptionsContainer">
                        <!-- Package options will be dynamically loaded here -->
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" id="savePackageSelection">Add Package</button>
                </div>
            </div>
        </div>
    </div>
@endsection


@section('js')
    <script src="{{ asset('/') }}backEnd/assets/vendor/datetimepicker/moment.min.js"></script>
    <script src="{{ asset('/') }}backEnd/assets/vendor/datetimepicker/bootstrap-datetimepicker.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.datetimepicker').datetimepicker({
                icons: {
                    next: 'fa fa-angle-right',
                    previous: 'fa fa-angle-left'
                },
                format: 'DD-MM-YYYY',
                defaultDate: new Date(),
            });

            $('.select2').select2();

            var currentRowToEdit = null;

            function hasProductRow(productId, ignoreRow) {
                var exists = false;

                $('#prod_row .product_id').each(function() {
                    if ($(this).val() != productId) {
                        return;
                    }

                    if (ignoreRow && $(this).closest('tr').is(ignoreRow)) {
                        return;
                    }

                    exists = true;
                    return false;
                });

                return exists;
            }

            function hasPackageRow(productId, packageId, ignoreRow) {
                var exists = false;

                $('#prod_row tr').each(function() {
                    var rowProductId = $(this).find('.product_id').val();
                    var rowPackageId = $(this).find('.package_id').val();

                    if (rowProductId != productId || rowPackageId != packageId) {
                        return;
                    }

                    if (ignoreRow && $(this).is(ignoreRow)) {
                        return;
                    }

                    exists = true;
                    return false;
                });

                return exists;
            }

            function findVisibleProductRow(productId) {
                var match = null;

                $('#prod_row tr').not('.grouped-package-row').each(function() {
                    if ($(this).find('.product_id').val() == productId) {
                        match = $(this);
                        return false;
                    }
                });

                return match;
            }

            function refreshPackageLines(productId) {
                var visibleRow = findVisibleProductRow(productId);

                if (!visibleRow || !visibleRow.length) {
                    return;
                }

                var packageNames = [];

                $('#prod_row tr').each(function() {
                    if ($(this).find('.product_id').val() == productId) {
                        var packageName = $.trim($(this).attr('data-package-name') || $(this).find('.package-label').text());
                        if (packageName && packageNames.indexOf(packageName) === -1) {
                            packageNames.push(packageName);
                        }
                    }
                });

                var productCell = visibleRow.find('td.text-left').eq(1);
                var packageLines = productCell.find('.package-lines');

                if (!packageLines.length) {
                    packageLines = $('<div class="package-lines mt-1"></div>').appendTo(productCell);
                }

                packageLines.empty();

                packageNames.forEach(function(packageName) {
                    var line = $('<small class="text-primary d-block"></small>');
                    line.append($('<b></b>').text('Package: '));
                    line.append(document.createTextNode(packageName));
                    packageLines.append(line);
                });
            }

            function getProductPackageIds(productId) {
                var packageIds = [];

                $('#prod_row tr').each(function() {
                    if ($(this).find('.product_id').val() == productId) {
                        var packageId = $(this).find('.package_id').val();
                        if (packageId) {
                            packageIds.push(String(packageId));
                        }
                    }
                });

                return packageIds;
            }

            $(document).on('change', '#product', function() {
                var selectedOption = $(this).find(':selected');
                var has_variant = selectedOption.data('variant');
                var packages_count = parseInt(selectedOption.data('packages-count')) || 0;
                var product_id = $(this).val();

                if (!product_id) return;

                currentRowToEdit = null;

                $('.loader').css('display', 'block');
                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

                if (packages_count > 0) {
                    $.ajax({
                        url: '{{ route('admin.ajax.get.product_packages.modal') }}',
                        type: 'POST',
                        data: {
                            _token: CSRF_TOKEN,
                            id: product_id
                        },
                        success: function(data) {
                            $('#packageOptionsContainer').html(data);
                            $('#productPackageModal').modal('show');
                            $('.loader').css('display', 'none');
                        }
                    });
                } else if (has_variant == 1) {
                    $('#productVariant').modal('show');
                    $.ajax({
                        url: '{{ route('admin.ajax.get.product.modal.edit') }}',
                        type: 'POST',
                        data: {
                            _token: CSRF_TOKEN,
                            id: product_id
                        },
                        success: function(data) {
                            $('#variantOptions').html(data);
                            $('.loader').css('display', 'none');
                        }
                    });
                } else {
                    $.ajax({
                        url: '{{ Auth::guard('admin')->check() ? route('admin.ajax.get.products') : (Auth::guard('manager')->check() ? route('manager.ajax.get.products') : (Auth::guard('employee')->check() ? route('employee.ajax.get.products') : '')) }}',
                        type: 'POST',
                        data: {
                            _token: CSRF_TOKEN,
                            id: product_id
                        },
                        success: function(data) {
                                console.log('ajax get products response length:', (data || '').length);
                                if (!data || data.trim() === '') {
                                    console.warn('Empty product row HTML returned for product id', product_id);
                                    alert('No product row returned from server for this product. Check server logs.');
                                } else {
                                    $('#prod_row').append(data);
                                    finalCalc();
                                }
                                $('.loader').css('display', 'none');
                        }
                    });
                }
            });

            $(document).on('click', '.edit_package_btn', function() {
                currentRowToEdit = $(this).closest('tr');
                var product_id = $(this).data('product-id');
                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
                $('.loader').css('display', 'block');

                $.ajax({
                    url: '{{ route('admin.ajax.get.product_packages.modal') }}',
                    type: 'POST',
                    data: {
                        _token: CSRF_TOKEN,
                        id: product_id
                    },
                    success: function(data) {
                        $('#packageOptionsContainer').html(data);

                        // Pre-select all packages already attached to this product.
                        try {
                            var selectedPackageIds = [];
                            if (currentRowToEdit) {
                                var productId = currentRowToEdit.find('.product_id').val();
                                selectedPackageIds = getProductPackageIds(productId);
                            }
                            $('#packageOptionsContainer input[name="modal_package_selection[]"]').prop('checked', false);
                            selectedPackageIds.forEach(function(packageId) {
                                $('#packageOptionsContainer input[name="modal_package_selection[]"][value="' + packageId + '"]').prop('checked', true);
                            });
                            if (selectedPackageIds.length === 0 && currentRowToEdit) {
                                var currentPackageId = currentRowToEdit.find('.package_id').val();
                                if (currentPackageId) {
                                    $('#packageOptionsContainer').find('input[name="modal_package_selection[]"][value="' + currentPackageId + '"]').prop('checked', true);
                                }
                            }
                        } catch (e) {
                            // ignore
                        }
                        $('#productPackageModal').modal('show');
                        $('.loader').css('display', 'none');
                    }
                });
            });

            $('#productPackageModal').on('click', '#savePackageSelection', function() {
                var package_ids = $('#productPackageModal input[name="modal_package_selection[]"]:checked').map(function() {
                    return $(this).val();
                }).get();

                if (!package_ids.length) {
                    alert('Please select at least one package!');
                    return;
                }
                var product_id = $('#modal_product_id').val();

                var editRow = currentRowToEdit;
                var editQty = editRow ? editRow.find('.qty').val() : 1;
                var rowsToRemove = $('#prod_row tr').filter(function() {
                    return $(this).find('.product_id').val() == product_id;
                });

                rowsToRemove.remove();

                $('.loader').css('display', 'block');

                function insertPackageRow(index) {
                    if (index >= package_ids.length) {
                        refreshPackageLines(product_id);
                        $('#productPackageModal').modal('hide');
                        $('.loader').css('display', 'none');
                        currentRowToEdit = null;
                        return;
                    }

                    $.ajax({
                        url: '{{ route('admin.ajax.get.package.row') }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            product_id: product_id,
                            package_id: package_ids[index]
                        },
                        success: function(data) {
                            var newRow = $(data);

                            if (index === 0) {
                                newRow.find('.qty').val(editQty || 1);
                                $('#prod_row').append(newRow);
                                newRow.find('.qty').trigger('change');
                            } else {
                                newRow.addClass('d-none grouped-package-row');
                                $('#prod_row').append(newRow);
                            }

                            insertPackageRow(index + 1);
                        },
                        error: function() {
                            insertPackageRow(index + 1);
                        }
                    });
                }

                insertPackageRow(0);
            });

            $('#productVariant').on('click', '#saveVariantSelection', function() {
                var choice_attributes = [];
                $('#variantOptions input[type="radio"]:checked').each(function() {
                    choice_attributes.push($(this).val());
                });

                var product_id = $('#product').val();
                var qty = $('#qty2').val();
                $.ajax({
                    url: '{{ route('admin.ajax.get.modal.variant') }}',
                    type: 'POST',
                    data: {
                        _token: '{{ csrf_token() }}',
                        id: product_id,
                        choice_attributes: choice_attributes,
                        qty: qty,
                    },
                    success: function(data) {
                        if (data) {
                            $('.no-product').css('display', 'none');
                        } else {
                            $('.no-product').css('display', 'table-row');
                        }
                        $('#prod_row').append(data);
                        finalCalc();
                        $('#productVariant').modal('hide');
                        $('.loader').css('display', 'none');
                    }
                });
            });




            $("#courier_id").on('change', function() {
                $('.loader').css('display', 'block');
                $("#city_id").empty();
                $("#city_id").append('<option value="">Select A City</option>');
                $("#zone_id").empty();
                $("#zone_id").append('<option value="">Select A Zone</option>');
                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: '{{ Auth::guard('admin')->check() ? route('admin.courier.ajax.get.cities') : (Auth::guard('manager')->check() ? route('manager.courier.ajax.get.cities') : (Auth::guard('employee')->check() ? route('employee.courier.ajax.get.cities') : '')) }}',
                    type: 'POST',
                    data: {
                        _token: CSRF_TOKEN,
                        id: $(this).val()
                    },
                    success: function(data) {
                        $("#city_id").empty();
                        $("#city_id").append('<option value="">Select A City</option>');
                        $.each(data, function(index, value) {
                            $("#city_id").append(new Option(value, index));
                        });
                        $('.loader').css('display', 'none');
                    }
                });


            });


            $("#city_id").on('change', function() {
                $('.loader').css('display', 'block');
                var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
                $.ajax({
                    url: '{{ Auth::guard('admin')->check() ? route('admin.courier.ajax.get.zones') : (Auth::guard('manager')->check() ? route('manager.courier.ajax.get.zones') : (Auth::guard('employee')->check() ? route('employee.courier.ajax.get.zones') : '')) }}',
                    type: 'POST',
                    data: {
                        _token: CSRF_TOKEN,
                        id: $(this).val()
                    },
                    success: function(data) {
                        $("#zone_id").empty();
                        $("#zone_id").append('<option value="">Select A Zone</option>');
                        $.each(data, function(index, value) {
                            $("#zone_id").append(new Option(value, index));
                        });
                        $('.loader').css('display', 'none');
                    }
                });
            });

            // Initial package names combined display on page load
            var processedProductIds = [];
            $('#prod_row tr.package-order-row').each(function() {
                var productId = $(this).find('.product_id').val();
                if (productId && processedProductIds.indexOf(productId) === -1) {
                    processedProductIds.push(productId);
                    refreshPackageLines(productId);
                }
            });
        });
    </script>
    <script>
        function calcSubTotal() {
            var result = 0;
            $('.total_price').each(function() {
                var price = parseFloat($(this).val().replace(/,/g, '')) || 0;
                result += price;
            });
            $('#sub_total').val(result.toFixed(2)); // comma na thakle
            return result;
        }

        function finalCalc() {
            var sub_total = calcSubTotal();
            var shipping_cost = parseFloat($('#shipping_cost').val().replace(/,/g, '')) || 0;
            var discount = parseFloat($('#discount').val().replace(/,/g, '')) || 0;

            var total = (sub_total + shipping_cost) - discount;
            $('#total').val(total.toFixed(2));
        }

        $(document).on('keyup change', '.qty', function() {
            var row = $(this).closest('tr');
            var qty = parseInt($(this).val()) || 0;
            var price = parseFloat(row.find('.price').val().replace(/,/g, '')) || 0;
            var total_price = qty * price;
            row.find('.total_price').val(total_price.toFixed(2));
            row.find('td.total_price_display').text(total_price.toFixed(2));

            // Sync quantity to other rows of the same product if it's a package
            if (row.hasClass('package-order-row')) {
                var productId = row.find('.product_id').val();
                $('#prod_row tr.package-order-row').each(function() {
                    if ($(this).find('.product_id').val() == productId && !$(this).is(row)) {
                        $(this).find('.qty').val(qty);
                        var otherPrice = parseFloat($(this).find('.price').val().replace(/,/g, '')) || 0;
                        var otherTotal = qty * otherPrice;
                        $(this).find('.total_price').val(otherTotal.toFixed(2));
                        $(this).find('td.total_price_display').text(otherTotal.toFixed(2));
                    }
                });
            }

            finalCalc();
        });


        $(document).on('keyup change', '#shipping_cost, #discount', function() {
            var val = $(this).val().replace(/,/g, ''); // comma remove
            val = parseFloat(val) || 0;

            finalCalc();
        });

        $(document).on('click', '.remove_btn', function() {
            var row = $(this).closest("tr");
            if (row.hasClass('package-order-row')) {
                var productId = row.find('.product_id').val();
                $('#prod_row tr').filter(function() {
                    return $(this).find('.product_id').val() == productId;
                }).remove();
            } else {
                row.remove();
            }
            finalCalc();
        });

        $('form').on('submit', function() {
            $('#sub_total, #shipping_cost, #discount, #total').each(function() {
                var val = $(this).val().toString().replace(/,/g, '');
                $(this).val(val);
            });
        });


        $(document).on('click', '.attr_checkbox', function() {
            $('.loader').css('display', 'block');
            var choice_attributes = [];
            $(this).closest('td').find('.attr_checkbox:checked').each(function() {
                choice_attributes.push($(this).val());
            });

            var product_id = $(this).closest('td').parent().find('.product_id').val();
            var quantity = $(this).closest('td').parent().find('.qty').val();

            var that = $(this);
            var parent = that.closest('tr');
            var CSRF = `{{ csrf_token() }}`;
            $.ajax({
                type: "POST",
                url: `{{ route('admin.ajax.get.variant') }}`,
                data: {
                    _token: CSRF,
                    choice_attributes: choice_attributes,
                    id: product_id,
                    quantity: quantity
                },
                success: function(res) {
                    // console.log(res);
                    parent.find('.product_sku').val(res.attribute.sku);
                    //stock
                    if (res.attribute.stock > 0) {
                        parent.find('.stock_in').removeClass('d-none').addClass('d-block');
                        parent.find('.stock_out').removeClass('d-block').addClass('d-none');
                    } else {
                        parent.find('.stock_out').removeClass('d-none').addClass('d-block');
                        parent.find('.stock_in').removeClass('d-block').addClass('d-none');
                    }

                    that.closest('td').parent().find('.total_price', that).text(res.attribute.price *
                        quantity).val(res.attribute.price * quantity);
                    that.closest('td').parent().find('.total_price_display', that).text(res.attribute
                        .price *
                        quantity).val(res.attribute.price * quantity);
                    that.closest('td').parent().find('.price', that).text(res.attribute.price).val(res
                        .attribute
                        .price);
                    parent.find('.sku .sku-name').text(res.attribute.sku);


                    if (res) {
                        $('.no-product').css('display', 'none');
                    } else {
                        $('.no-product').css('display', 'table-row');
                    }
                    that.closest('td').html(res.html);
                    finalCalc();
                    // $('#productVariant').modal('hide');
                    // $('.loader').css('display', 'none');
                }
            });

        });
    </script>
@endsection
