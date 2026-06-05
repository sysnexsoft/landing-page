@extends('backEnd.admin.layouts.master')

@section('title')
    Couriers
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
            font-size: 14px;
            margin: 0 5px;
            cursor: pointer;
        }

        .action-icons i:hover {
            opacity: 0.7;
        }

        .modal-header {
            background: #f8f9fa;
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
                        <h3 class="mb-0">Couriers</h3>
                        <small class="text-muted">Manage delivery couriers</small>
                    </div>

                    <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#add_courier">

                        + Add Courier

                    </button>

                </div>

                {{-- TABLE --}}
                <div class="card">

                    <div class="card-body table-responsive">

                        <table class="table table-bordered table-hover text-center">

                            <thead>
                                <tr>
                                    <th width="5%">SL</th>
                                    <th class="text-left">Courier Name</th>
                                    <th>Charge</th>
                                    <th>City</th>
                                    <th>Zone</th>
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
                                            {{ $item->courier_name }}
                                        </td>

                                        <td>
                                            {{ $item->courier_charge }}
                                        </td>

                                        <td>
                                            @if ($item->is_city == 1)
                                                <span class="badge badge-success">Yes</span>
                                            @else
                                                <span class="badge badge-danger">No</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($item->is_zone == 1)
                                                <span class="badge badge-success">Yes</span>
                                            @else
                                                <span class="badge badge-danger">No</span>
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

                                            <i class="fa fa-edit text-primary edit_cour_btn" data-toggle="modal"
                                                data-target="#edit_courier" data-id="{{ $item->id }}"
                                                data-courier_name="{{ $item->courier_name }}"
                                                data-courier_charge="{{ $item->courier_charge }}"
                                                data-is_city="{{ $item->is_city }}" data-is_zone="{{ $item->is_zone }}"
                                                data-status="{{ $item->status }}"></i>

                                            <a href="{{ Auth::guard('admin')->check()
                                                ? route('admin.courier.delete', $item->id)
                                                : route('manager.courier.delete', $item->id) }}"
                                                onclick="return confirm('Are you sure?')">

                                                <i class="fa fa-trash text-danger"></i>

                                            </a>

                                        </td>

                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="7" class="text-center text-danger font-weight-bold py-4">
                                            No Couriers Found!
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
<div class="modal fade" id="add_courier">
    <div class="modal-dialog modal-sm modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5>Add Courier</h5>
            </div>

            <div class="modal-body">

                <form method="POST"
                    action="{{ Auth::guard('admin')->check() ? route('admin.courier.store') : route('manager.courier.store') }}">

                    @csrf

                    <input type="text" name="courier_name" class="form-control mb-2" placeholder="Name" required>

                    <input type="text" name="courier_charge" class="form-control mb-2" placeholder="Charge" required>

                    <div class="form-check mb-2">
                        <input type="checkbox" name="is_city">
                        <label>City</label>
                    </div>

                    <div class="form-check mb-2">
                        <input type="checkbox" name="is_zone">
                        <label>Zone</label>
                    </div>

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
<div class="modal fade" id="edit_courier">
    <div class="modal-dialog modal-sm modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">
                <h5>Edit Courier</h5>
            </div>

            <div class="modal-body">

                <form method="POST"
                    action="{{ Auth::guard('admin')->check() ? route('admin.courier.update') : route('manager.courier.update') }}">

                    @csrf

                    <input type="hidden" name="id" id="id">

                    <input type="text" name="courier_name" id="courier_name_e" class="form-control mb-2">

                    <input type="text" name="courier_charge" id="courier_charge_e" class="form-control mb-2">

                    <div class="form-check mb-2">
                        <input type="checkbox" id="is_city_e" name="is_city">
                        <label>City</label>
                    </div>

                    <div class="form-check mb-2">
                        <input type="checkbox" id="is_zone_e" name="is_zone">
                        <label>Zone</label>
                    </div>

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
        $('.edit_cour_btn').on('click', function() {

            $('#id').val($(this).data('id'));
            $('#courier_name_e').val($(this).data('courier_name'));
            $('#courier_charge_e').val($(this).data('courier_charge'));

            $('#is_city_e').prop('checked', $(this).data('is_city') == 1);
            $('#is_zone_e').prop('checked', $(this).data('is_zone') == 1);

            $('#status_e').val($(this).data('status'));

        });
    </script>
@endsection
