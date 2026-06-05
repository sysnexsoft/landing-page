@extends('backEnd.admin.layouts.master')

@section('title', 'Product Packages')

@section('css')
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .table td, .table th {
            vertical-align: middle !important;
        }

        .package-list {
            display: block;
        }

        .package-row {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            padding: 10px 0;
            border-bottom: 1px dashed #e9ecef;
        }

        .package-row:last-child {
            border-bottom: 0;
            padding-bottom: 0;
        }

        .package-info {
            text-align: left;
            line-height: 1.45;
        }

        .package-info strong {
            display: block;
        }

        .package-meta {
            color: #6c757d;
            font-size: 12px;
        }

        .package-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .status-alert {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 88px;
            padding: 6px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
        }

        .status-alert.active {
            background: #e8f7ee;
            color: #1e7e34;
        }

        .status-alert.inactive {
            background: #fdebec;
            color: #c82333;
        }

        .action-btn {
            display: inline-flex;
            gap: 6px;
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

        .search-input {
            min-width: 220px;
            height: 38px;
            border-radius: 6px;
        }

        .select2-container .select2-selection--single {
            height: 38px !important;
            border: 1px solid #ced4da;
            border-radius: 6px;
        }
        .select2-container--default .select2-selection--single .select2-selection__rendered {
            line-height: 38px !important;
        }
        .select2-container--default .select2-selection--single .select2-selection__arrow {
            height: 38px !important;
        }

        .action-btn a,
        .action-btn button {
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
            border: 0;
        }

        .action-btn .delete-btn {
            background: #ffecec;
            color: #dc3545;
            border: 0;
        }
    </style>
@endsection

@section('body')
    <div class="dashboard-wrapper">
        <div class="dashboard-ecommerce">
            <div class="container-fluid dashboard-content">

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h3 class="mb-0">Product Packages</h3>
                        <small class="text-muted">Manage all package variants from here</small>
                    </div>

                    <a href="{{ route('admin.package.create') }}" class="btn btn-success">
                        <i class="fa fa-plus"></i> Add Package
                    </a>
                </div>

                <div class="card shadow-sm">
                    <div class="card-body border-bottom">
                        <div class="d-flex justify-content-end">
                            <form action="{{ route('admin.package.index') }}" method="GET"
                                class="d-flex flex-md-row flex-column align-items-end">
                                <select name="product_id" id="search-product-id" class="form-control search-input mb-md-0 mb-2 mr-md-2 select2">
                                    <option value="">All Products</option>
                                    @foreach ($products as $product)
                                        <option value="{{ $product->id }}"
                                            {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }}
                                        </option>
                                    @endforeach
                                </select>

                                <select name="status" class="form-control search-input mb-md-0 mb-2 mr-md-2">
                                    <option value="">All Status</option>
                                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published</option>
                                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Unpublish</option>
                                </select>

                                <div class="d-flex">
                                    <button class="btn btn-info mr-2" type="submit">
                                        <i class="fa fa-search"></i> Search
                                    </button>

                                    <a href="{{ route('admin.package.index') }}" class="btn btn-dark">
                                        <i class="fa fa-sync"></i>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover text-center">
                            <thead>
                                <tr>
                                    <th width="5%">SL</th>
                                    <th class="text-left">Product</th>
                                    <th class="text-left">Packages</th>
                                    <th width="10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data as $key => $item)
                                    <tr>
                                        <td>{{ $data->firstItem() + $key }}</td>
                                        <td class="text-left">
                                            <strong>{{ $item->name }}</strong>
                                            <br>
                                            <small class="text-muted">SKU: {{ $item->sku }}</small>
                                        </td>
                                        <td class="text-left">
                                            <div class="package-list">
                                                @forelse($item->productPackages as $package)
                                                    <div class="package-row">
                                                        <div class="package-info">
                                                            <strong>{{ $package->name }}</strong>
                                                            <div class="package-meta">
                                                                Price: ৳ {{ number_format($package->price, 2) }}
                                                                @if ($package->sale_price !== null)
                                                                    | Sale: ৳ {{ number_format($package->sale_price, 2) }}
                                                                @endif
                                                                | Qty: {{ $package->out_qty }}
                                                            </div>
                                                        </div>

                                                        <div class="package-actions">
                                                            <a href="{{ route('admin.package.status', [$package->id, $package->status ? 0 : 1]) }}"
                                                                class="status-alert {{ $package->status ? 'active' : 'inactive' }}"
                                                                onclick="return confirm('Change this package status?')">
                                                                {{ $package->status ? 'Published' : 'Unpublished' }}
                                                            </a>
                                                        </div>
                                                    </div>
                                                @empty
                                                    <span class="text-muted">No Package Found</span>
                                                @endforelse
                                            </div>
                                        </td>
                                        <td>
                                            <div class="action-btn">
                                                <a href="{{ route('admin.package.edit', $item->id) }}" class="edit-btn" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>

                                                <form action="{{ route('admin.package.delete', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure to delete this package?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="delete-btn" title="Delete">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-danger font-weight-bold">No Packages Found!</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-12">
                        {{ $data->appends(request()->query())->links() }}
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
            $('#search-product-id').select2({
                placeholder: "Search Product...",
                width: 'resolve'
            });
        });
    </script>
@endsection
