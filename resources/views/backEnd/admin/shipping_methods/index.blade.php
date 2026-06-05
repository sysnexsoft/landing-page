@extends('backEnd.admin.layouts.master')

@section('title')
    Shipping Methods
@endsection

@section('css')
    <style>
        .card {
            border: none;
            border-radius: 10px;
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

        .action-icons i {
            margin: 0 5px;
            cursor: pointer;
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
                        <h3 class="mb-0">Shipping Methods</h3>
                        <small class="text-muted">Manage delivery charges & zones</small>
                    </div>

                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#add_shipp_meth">

                        + Add Method

                    </button>

                </div>

                {{-- TABLE --}}
                <div class="card">

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-hover text-center">

                            <thead>
                                <tr>
                                    <th width="5%">SL</th>
                                    <th class="text-left">Type</th>
                                    <th>Text</th>
                                    <th>Amount</th>
                                    <th>Default</th>
                                    <th>Status</th>
                                    <th width="10%">Action</th>
                                </tr>
                            </thead>

                            <tbody>

                                @php($i = 1)

                                @forelse ($data as $item)
                                    <tr>

                                        <td>{{ $i++ }}</td>

                                        <td class="text-left font-weight-bold">
                                            {{ $item->type }}
                                        </td>

                                        <td>
                                            {{ $item->text }}
                                        </td>

                                        <td>
                                            {{ $item->amount }}
                                        </td>

                                        <td>
                                            @if ($item->is_default == 1)
                                                <span class="badge badge-success">Default</span>
                                            @else
                                                <a href="{{ route('admin.shipping_methods.default.status', [$item->id, 1]) }}"
                                                    onclick="return confirm('Set as default?')" class="badge badge-danger">

                                                    Set Default

                                                </a>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($item->status == 1)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>

                                        <td class="action-icons">

                                            <i class="fa fa-edit text-primary edit_sm_btn" data-toggle="modal"
                                                data-target="#edit_shipp_meth" data-id="{{ $item->id }}"
                                                data-type="{{ $item->type }}" data-text="{{ $item->text }}"
                                                data-amount="{{ $item->amount }}" data-status="{{ $item->status }}"></i>

                                            <a href="{{ route('admin.shipping_methods.delete', $item->id) }}"
                                                onclick="return confirm('Delete this method?')">

                                                <i class="fa fa-trash text-danger"></i>

                                            </a>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center text-danger font-weight-bold py-4">
                                            No Shipping Methods Found!
                                        </td>
                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection

{{-- ADD MODAL --}}
<div class="modal fade" id="add_shipp_meth">
    <div class="modal-dialog modal-sm modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5>Add Shipping Method</h5>
            </div>

            <div class="modal-body">

                <form method="POST" action="{{ route('admin.shipping_methods.store') }}">
                    @csrf

                    <input type="text" name="type" class="form-control mb-2" placeholder="Type" required>

                    <input type="text" name="text" class="form-control mb-2" placeholder="Text" required>

                    <input type="number" name="amount" class="form-control mb-2" placeholder="Amount" required>

                    <select name="status" class="form-control mb-2">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>

                    <button class="btn btn-success btn-block">Save</button>

                </form>

            </div>

        </div>

    </div>
</div>

{{-- EDIT MODAL --}}
<div class="modal fade" id="edit_shipp_meth">
    <div class="modal-dialog modal-sm modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5>Edit Shipping Method</h5>
            </div>

            <div class="modal-body">

                <form method="POST" action="{{ route('admin.shipping_methods.update') }}">
                    @csrf

                    <input type="hidden" name="id" id="id_e">

                    <input type="text" name="type" id="type_e" class="form-control mb-2">

                    <input type="text" name="text" id="text_e" class="form-control mb-2">

                    <input type="number" name="amount" id="amount_e" class="form-control mb-2">

                    <select name="status" id="status_e" class="form-control mb-2">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>

                    <button class="btn btn-primary btn-block">Update</button>

                </form>

            </div>

        </div>

    </div>
</div>

@section('js')
    <script>
        $('.edit_sm_btn').on('click', function() {

            $('#id_e').val($(this).data('id'));
            $('#type_e').val($(this).data('type'));
            $('#text_e').val($(this).data('text'));
            $('#amount_e').val($(this).data('amount'));
            $('#status_e').val($(this).data('status'));

        });
    </script>
@endsection
