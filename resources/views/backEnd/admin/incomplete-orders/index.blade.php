@extends('backEnd.admin.layouts.master')

@section('title')
    Incomplete Orders
@endsection

@section('css')
    <link rel="stylesheet" href="{{ asset('backEnd/assets/vendor/datetimepicker/bootstrap-datetimepicker.min.css') }}">

    <style>
        .card {
            border: none;
            border-radius: 10px;
        }

        .card-body {
            padding: 20px;
        }

        .table td,
        .table th {
            vertical-align: middle !important;
        }

        .table thead th {
            background: #f8f9fa;
            font-weight: 600;
            font-size: 14px;
            white-space: nowrap;
        }

        .btn {
            border-radius: 6px;
        }

        .customer-name {
            font-weight: 600;
        }

        .product-item {
            border-bottom: 1px dashed #eee;
            padding-bottom: 6px;
            margin-bottom: 6px;
        }

        .product-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .edit-note {
            cursor: pointer;
            color: #007bff;
            margin-right: 5px;
        }

        .note-box {
            min-width: 160px;
        }

        @media (max-width: 576px) {
            .table {
                min-width: 1100px;
            }
        }
    </style>
@endsection

@section('body')

    <div class="dashboard-wrapper">
        <div class="dashboard-ecommerce">

            <div class="container-fluid dashboard-content">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="mb-0">Incomplete Orders</h3>
                        <small class="text-muted">Manage abandoned orders</small>
                    </div>
                </div>

                <div class="card">

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-hover">

                            <thead>
                                <tr>
                                    <th width="4%">SL</th>
                                    <th width="10%">Date</th>
                                    <th width="18%">Customer</th>
                                    <th width="38%">Products</th>
                                    <th width="8%">Total</th>
                                    <th width="12%">Note</th>
                                    <th width="10%">Actions</th>
                                </tr>
                            </thead>

                            <tbody>

                                @php
                                    $itemsData = $data ?? [];
                                @endphp

                                @for ($i = 0; $i < count($itemsData); $i++)
                                    @php
                                        $item = $itemsData[$i];
                                        $items = $item->abandoned_item;
                                        if (is_string($items)) {
                                            $items = json_decode($items, true);
                                        }
                                        if (!is_array($items)) {
                                            $items = [];
                                        }
                                    @endphp

                                    <tr id="tr_{{ $item->id }}">

                                        {{-- SL --}}
                                        <td>{{ $i + 1 }}</td>

                                        {{-- DATE --}}
                                        <td>
                                            <strong>{{ date('d M, Y', strtotime($item->created_at)) }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ date('h:i A', strtotime($item->created_at)) }}
                                            </small>
                                        </td>

                                        {{-- CUSTOMER --}}
                                        <td>
                                            <div class="customer-name">{{ $item->customer_name }}</div>

                                            <a href="tel:{{ $item->customer_phone }}">
                                                {{ $item->customer_phone }}
                                            </a>

                                            <br>

                                            <small>{{ $item->customer_address }}</small>
                                        </td>

                                        {{-- PRODUCTS --}}
                                        <td>

                                            @for ($j = 0; $j < count($items); $j++)
                                                @php
                                                    $abandoned_item = $items[$j];
                                                    $product = \App\Product::find(
                                                        $abandoned_item['product_id'] ?? null,
                                                    );

                                                    $attributes = $abandoned_item['attributes'] ?? [];

                                                    if (is_string($attributes)) {
                                                        $attributes = json_decode($attributes, true);
                                                    }

                                                    if (!is_array($attributes)) {
                                                        $attributes = [];
                                                    }
                                                @endphp

                                                <div class="product-item">

                                                    <strong class="text-danger">
                                                        {{ $abandoned_item['qty'] ?? 0 }}x
                                                    </strong>
                                                    {{ $product->name ?? 'Product Deleted' }}
                                                    @if(!empty($attributes))
                                                        @if ($attributes['type'] === 'package')
                                                            <small class="badge bg-secondary product-meta">
                                                                <b>Package:</b>
                                                                {{ $attributes['package_name'] }}
                                                                (Qty: {{ $attributes['amount'].' '.$attributes['unit'] }})
                                                            </small>
                                                        @elseif ($attributes['type'] === 'combo')
                                                            <span class="badge bg-primary product-meta">
                                                                <b>Combo</b> (Qty: {{ $attributes['amount'].' '.$attributes['unit'] }})
                                                            </span>
                                                        @else
                                                            <span class="badge bg-info product-meta text-dark">Qty: {{ $attributes['amount'].' '.$attributes['unit'] }}</span>
                                                        @endif
                                                    @endif
                                                    <br>
                                                </div>
                                            @endfor
                                        </td>

                                        {{-- TOTAL --}}
                                        <td>
                                            <strong>
                                                {{ $web_settings->currency_sign }}
                                                {{ number_format($item->total, 2) }}
                                            </strong>
                                        </td>

                                        {{-- NOTE --}}
                                        <td class="note-box">

                                            <i class="fa fa-edit edit-note" data-id="{{ $item->id }}"
                                                data-note="{{ $item->note }}"></i>

                                            {{ $item->note ?? 'No Note' }}

                                        </td>

                                        {{-- ACTION --}}
                                        <td>

                                            <div class="d-flex flex-column">

                                                @if (Auth::guard('admin')->check())
                                                    <a href="{{ route('admin.incomplete.order.create', $item->id) }}"
                                                        class="btn btn-primary btn-sm mb-1">
                                                        Create
                                                    </a>

                                                    <a href="{{ route('admin.incomplete.order.delete', $item->id) }}"
                                                        class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">
                                                        Delete
                                                    </a>
                                                @elseif (Auth::guard('manager')->check())
                                                    <a href="{{ route('manager.incomplete.order.create', $item->id) }}"
                                                        class="btn btn-primary btn-sm mb-1">
                                                        Create
                                                    </a>

                                                    <a href="{{ route('manager.incomplete.order.delete', $item->id) }}"
                                                        class="btn btn-danger btn-sm" onclick="return confirm('Delete?')">
                                                        Delete
                                                    </a>
                                                @elseif (Auth::guard('employee')->check())
                                                    <a href="{{ route('employee.incomplete.order.create', $item->id) }}"
                                                        class="btn btn-primary btn-sm">
                                                        Create
                                                    </a>
                                                @endif

                                            </div>

                                        </td>

                                    </tr>
                                @endfor

                                @if (count($itemsData) == 0)
                                    <tr>
                                        <td colspan="7" class="text-center text-danger font-weight-bold py-4">
                                            No Incomplete Orders Found!
                                        </td>
                                    </tr>
                                @endif

                            </tbody>

                        </table>

                        <div class="mt-3">
                            {{ $data->links() }}
                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

@endsection

@section('js')
    <script>
        $(document).on('click', '.edit-note', function() {

            $('#id_e').val($(this).data('id'));
            $('#note').val($(this).data('note'));
            $('#note_modal').modal('show');

        });
    </script>
@endsection
