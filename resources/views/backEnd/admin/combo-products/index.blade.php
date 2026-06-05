@extends('backEnd.admin.layouts.master')

@section('title', 'Combo Products')

@section('css')
    <style>
        .table td, .table th {
            vertical-align: middle !important;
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

        .action-btn a, .action-btn button {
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
                        <h3 class="mb-0">Combo Products</h3>
                        <small class="text-muted">Manage all combo offers from here</small>
                    </div>

                    <a href="{{ route('admin.combo.create') }}" class="btn btn-success">
                        <i class="fa fa-plus"></i>
                        Add Combo
                    </a>
                </div>

                <div class="card">
                    <div class="card-body border-bottom">
                        <div class="d-flex justify-content-end">
                            <form action="{{ route('admin.combo.index') }}" method="GET" class="d-flex flex-md-row flex-column align-items-end">
                                <select name="status" class="form-control search-input mb-md-0 mb-2 mr-md-2" style="min-width: 200px;">
                                    <option value="">All Status</option>
                                    <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Published</option>
                                    <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Unpublish</option>
                                </select>

                                <div class="d-flex">
                                    <button class="btn btn-info mr-2" type="submit">
                                        <i class="fa fa-search"></i> Search
                                    </button>
                                    <a href="{{ route('admin.combo.index') }}" class="btn btn-dark">
                                        <i class="fa fa-sync"></i>
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="card-body table-responsive">
                        <table class="table table-bordered table-hover text-center">
                            <thead style="background: #f8f9fa;">
                                <tr>
                                    <th width="5%">SL</th>
                                    <th class="text-left">Combo Name</th>
                                    <th>Price</th>
                                    <th>Sale Price</th>
                                    <th>Status</th>
                                    <th width="10%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($data as $key => $item)
                                    <tr>
                                        <td>{{ $data->firstItem() + $key }}</td>
                                        <td class="text-left">
                                            <strong>{{ $item->name }}</strong>
                                        </td>
                                        <td>৳ {{ number_format($item->price, 2) }}</td>
                                        <td>{{ $item->sale_price ? '৳ ' . number_format($item->sale_price, 2) : '-' }}</td>
                                        <td>
                                            <a href="{{ route('admin.combo.status', [$item->id, $item->status ? 0 : 1]) }}"
                                                class="status-alert {{ $item->status ? 'active' : 'inactive' }}"
                                                onclick="return confirm('Change status?')">
                                                {{ $item->status ? 'Published' : 'Unpublished' }}
                                            </a>
                                        </td>
                                        <td>
                                            <div class="action-btn">
                                                <a href="{{ route('admin.combo.edit', $item->id) }}" class="edit-btn" title="Edit">
                                                    <i class="fa fa-edit"></i>
                                                </a>
                                                <form action="{{ route('admin.combo.delete', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure to delete this combo?')">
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
                                        <td colspan="6" class="text-danger font-weight-bold">No Combo Found!</td>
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
