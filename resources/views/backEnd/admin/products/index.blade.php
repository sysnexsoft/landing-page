@extends('backEnd.admin.layouts.master')

@section('title')
    Products
@endsection

@section('css')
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

        .product-img {
            width: 45px !important;
            height: 45px !important;
            object-fit: cover !important;
            border-radius: 6px !important;
            border: 1px solid #eee !important;
            display: inline-block !important;
            opacity: 1 !important;
            visibility: visible !important;
        }

        .table thead th {
            background: #f8f9fa;
            font-weight: 600;
            font-size: 14px;
            white-space: nowrap;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .btn {
            border-radius: 6px;
        }

        .search-input {
            min-width: 220px;
            height: 38px;
            border-radius: 6px;
        }

        .action-btn a {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .action-btn .edit-btn {
            background: #eaf4ff;
            color: #007bff;
        }

        .action-btn .delete-btn {
            background: #ffecec;
            color: #dc3545;
        }

        .table-responsive {
            overflow-x: auto;
        }
    </style>
@endsection

@section('body')
    <div class="dashboard-wrapper">
        <div class="dashboard-ecommerce">
            <div class="container-fluid dashboard-content">

                {{-- HEADER --}}
                <div class="d-flex justify-content-between align-items-center mb-3">

                    <div>
                        <h3 class="mb-0">Products</h3>
                        <small class="text-muted">
                            Manage all products from here
                        </small>
                    </div>

                    <a href="{{ route('admin.product.create') }}" class="btn btn-success">

                        <i class="fa fa-plus"></i>
                        Add Product

                    </a>

                </div>

                {{-- CARD --}}
                <div class="card">

                    {{-- SEARCH --}}
                    <div class="card-body border-bottom">

                        <div class="d-flex justify-content-end">

                            <form action="" class="d-flex flex-md-row flex-column align-items-end">

                                <input type="text" class="form-control search-input mb-md-0 mb-2 mr-md-2" name="query"
                                    placeholder="Search product..." value="{{ request()->query('query') }}">

                                <div class="d-flex">

                                    <button class="btn btn-info mr-2" type="submit">

                                        <i class="fa fa-search"></i>
                                        Search

                                    </button>

                                    <a href="{{ route('admin.product') }}" class="btn btn-dark">

                                        <i class="fa fa-sync"></i>

                                    </a>

                                </div>

                            </form>

                        </div>

                    </div>

                    {{-- TABLE --}}
                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-hover text-center">

                            <thead>
                                <tr>
                                    <th width="5%">SL</th>
                                    <th width="8%">Image</th>
                                    <th class="text-left">Product</th>
                                    <th>Stock</th>
                                    <th class="text-left">Price</th>
                                    <th>Free Delivery</th>
                                    <th>Status</th>
                                    <th width="10%">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($data as $key => $item)
                                    <tr>

                                        <td>
                                            {{ $data->firstItem() + $key }}
                                        </td>

                                        <td>

                                            <img class="product-img"
                                                src="{{ $item->get_thumb ? asset($item->get_thumb->file_url) : asset('frontEnd/images/no_image.png') }}"
                                                alt="product">

                                        </td>

                                        <td class="text-left">

                                            <strong>
                                                {{ $item->name }}
                                            </strong>

                                            <br>

                                            <small class="text-muted">
                                                SKU:
                                                {{ $item->sku }}
                                            </small>

                                            @if($item->unit_name)
                                                <br>
                                                <small class="text-muted">
                                                    Unit:
                                                    {{ $item->unit_name }}
                                                </small>
                                            @endif

                                        </td>

                                        <td>

                                            <span class="badge badge-light">
                                                {{ $item->stock }}
                                            </span>

                                        </td>

                                        <td class="text-left">

                                            <div>
                                                <strong>
                                                    Regular:
                                                </strong>

                                                {{ $web_settings->currency_sign }}
                                                {{ $item->price }}
                                            </div>

                                            <div>

                                                <strong>
                                                    Sale:
                                                </strong>

                                                {{ $web_settings->currency_sign }}
                                                {{ $item->sale_price }}

                                            </div>

                                        </td>

                                        <td>

                                            @if ($item->is_free_delivery == 1)
                                                <a onclick="return confirm('Change free delivery status?')"
                                                    href="{{ Auth::guard('admin')->check() ? route('admin.product.free.shipping.status', [$item->id, 0]) : route('manager.product.free.shipping.status', [$item->id, 0]) }}"
                                                    class="badge badge-success">

                                                    Yes

                                                </a>
                                            @else
                                                <a onclick="return confirm('Change free delivery status?')"
                                                    href="{{ Auth::guard('admin')->check() ? route('admin.product.free.shipping.status', [$item->id, 1]) : route('manager.product.free.shipping.status', [$item->id, 1]) }}"
                                                    class="badge badge-danger">

                                                    No

                                                </a>
                                            @endif

                                        </td>

                                        <td>

                                            @if ($item->status == 1)
                                                <span class="badge badge-success">
                                                    Published
                                                </span>
                                            @else
                                                <span class="badge badge-danger">
                                                    Unpublished
                                                </span>
                                            @endif

                                        </td>

                                        <td>

                                            <div class="action-btn d-flex justify-content-center">

                                                <a href="{{ Auth::guard('admin')->check() ? route('admin.product.edit', $item->id) : route('manager.product.edit', $item->id) }}"
                                                    class="edit-btn mr-1">

                                                    <i class="fa fa-edit"></i>

                                                </a>

                                                <a href="{{ Auth::guard('admin')->check() ? route('admin.product.delete', $item->id) : route('manager.product.delete', $item->id) }}"
                                                    class="delete-btn"
                                                    onclick="return confirm('Are you sure to delete this product?')">

                                                    <i class="fa fa-trash"></i>

                                                </a>

                                            </div>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="8" class="text-center text-danger font-weight-bold py-4">

                                            No Product Found!

                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                        {{-- PAGINATION --}}
                        <div class="mt-3">

                            {{ $data->links() }}

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
@endsection
