@extends('backEnd.admin.layouts.master')

@section('title', 'Roles')

@php
    $admins = $data['admin'] ?? collect();
    $managers = $data['manager'] ?? collect();
    $employees = $data['employee'] ?? collect();
@endphp

@section('css')
    <style>
        .card {
            border: none;
            border-radius: 10px;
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

        .badge {
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .search-input {
            min-width: 250px;
            height: 40px;
            border-radius: 6px;
        }

        .btn {
            border-radius: 6px;
        }

        .user-title {
            font-weight: 600;
            color: #333;
        }

        .user-info {
            font-size: 13px;
            color: #777;
        }
    </style>
@endsection

@section('body')

    <div class="dashboard-wrapper">
        <div class="container-fluid dashboard-content">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <h3 class="mb-0">Roles</h3>
                    <small class="text-muted">Manage Admin, Manager & Employee</small>
                </div>

                <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#add_user">
                    Add User
                </button>

            </div>

            {{-- CARD --}}
            <div class="card">

                {{-- TABLE --}}
                <div class="card-body table-responsive">

                    <table class="table table-bordered table-hover text-center">

                        <thead>
                            <tr>
                                <th width="5%">SL</th>
                                <th class="text-left">Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Type</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @php $i = 1; @endphp

                            {{-- ADMIN --}}
                            @if (Auth::guard('admin')->check())

                                @foreach ($admins as $item)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td class="text-left">
                                            <div class="user-title">{{ $item->name }}</div>
                                        </td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>Admin</td>
                                        <td>
                                            @if ($item->status == 1)
                                                <span class="badge badge-success">Active</span>
                                            @else
                                                <span class="badge badge-danger">Inactive</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="javascript:void(0)" class="edit_cat_btn" data-toggle="modal"
                                                data-target="#edit_role" data-id="{{ $item->id }}"
                                                data-name="{{ $item->name }}" data-phone="{{ $item->phone }}"
                                                data-email="{{ $item->email }}" data-status="{{ $item->status }}"
                                                data-password="{{ $item->password }}" data-role="1">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                                @foreach ($managers as $item)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td class="text-left">{{ $item->name }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>Manager</td>
                                        <td>
                                            <span class="badge {{ $item->status ? 'badge-success' : 'badge-danger' }}">
                                                {{ $item->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="javascript:void(0)" class="edit_cat_btn" data-toggle="modal"
                                                data-target="#edit_role" data-id="{{ $item->id }}"
                                                data-name="{{ $item->name }}" data-phone="{{ $item->phone }}"
                                                data-email="{{ $item->email }}" data-status="{{ $item->status }}"
                                                data-password="{{ $item->password }}" data-role="2">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                                @foreach ($employees as $item)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td class="text-left">{{ $item->name }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>Employee</td>
                                        <td>
                                            <span class="badge {{ $item->status ? 'badge-success' : 'badge-danger' }}">
                                                {{ $item->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="javascript:void(0)" class="edit_cat_btn" data-toggle="modal"
                                                data-target="#edit_role" data-id="{{ $item->id }}"
                                                data-name="{{ $item->name }}" data-phone="{{ $item->phone }}"
                                                data-email="{{ $item->email }}" data-status="{{ $item->status }}"
                                                data-password="{{ $item->password }}" data-role="3">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                                {{-- MANAGER --}}
                            @elseif(Auth::guard('manager')->check())
                                @foreach ($employees as $item)
                                    <tr>
                                        <td>{{ $i++ }}</td>
                                        <td class="text-left">{{ $item->name }}</td>
                                        <td>{{ $item->phone }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>Employee</td>
                                        <td>
                                            <span class="badge {{ $item->status ? 'badge-success' : 'badge-danger' }}">
                                                {{ $item->status ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="javascript:void(0)" class="edit_cat_btn" data-toggle="modal"
                                                data-target="#edit_role" data-id="{{ $item->id }}"
                                                data-name="{{ $item->name }}" data-phone="{{ $item->phone }}"
                                                data-email="{{ $item->email }}" data-status="{{ $item->status }}"
                                                data-password="{{ $item->password }}" data-role="3">
                                                <i class="fa fa-edit"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach

                            @endif

                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </div>
    {{-- add modal --}}
    <div class="modal fade" id="add_user" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Add User</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form
                        action="{{ Auth::guard('admin')->check() ? route('admin.roles.store') : (Auth::guard('manager')->check() ? route('manager.roles.store') : '') }}"
                        method="post">
                        @csrf
                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" class="form-control" id="name" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone</label>
                            <input type="text" class="form-control" id="phone" name="phone" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" class="form-control" id="email" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="text" class="form-control" id="password" name="password" required>
                        </div>
                        @if (Auth::guard('admin')->check())
                            <div class="form-group">
                                <label for="role">Role</label>
                                <select name="role" id="role" class="form-control">
                                    <option value="1">Admin</option>
                                    <option value="2">Manager</option>
                                    <option value="3">Employee</option>
                                </select>
                            </div>
                        @elseif(Auth::guard('manager')->check())
                            <div class="form-group">
                                <label for="role">Role</label>
                                <select name="role" id="role" class="form-control">
                                    <option value="3">Employee</option>
                                </select>
                            </div>
                        @endif
                        <div class="form-group">
                            <label for="status">Status</label>
                            <select name="status" id="status" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="form-group text-center">
                            <input type="submit" class="btn btn-success" value="Add">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" id="edit_role" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle"
        aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLongTitle">Edit Role</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form
                        action="{{ Auth::guard('admin')->check() ? route('admin.roles.update') : (Auth::guard('manager')->check() ? route('manager.roles.update') : '') }}"
                        method="post">
                        @csrf
                        <input type="hidden" name="id" id="id">
                        <input type="hidden" name="old_password" id="old_password">
                        <input type="hidden" name="old_role" id="old_role">
                        <div class="form-group">
                            <label for="name_e">Name</label>
                            <input type="text" class="form-control" id="name_e" name="name" required>
                        </div>

                        <div class="form-group">
                            <label for="phone_e">Phone</label>
                            <input type="text" class="form-control" id="phone_e" name="phone" required>
                        </div>

                        <div class="form-group">
                            <label for="email_e">Email</label>
                            <input type="email" class="form-control" id="email_e" name="email" required>
                        </div>

                        <div class="form-group">
                            <label for="password_e">Password</label>
                            <input type="text" class="form-control" id="password_e" name="password">
                        </div>

                        @if (Auth::guard('admin')->check())
                            <div class="form-group">
                                <label for="role_e">Role</label>
                                <select name="role" id="role_e" class="form-control">
                                    <option value="1">Admin</option>
                                    <option value="2">Manager</option>
                                    <option value="3">Employee</option>
                                </select>
                            </div>
                        @elseif(Auth::guard('manager')->check())
                            <div class="form-group">
                                <label for="role_e">Role</label>
                                <select name="role" id="role_e" class="form-control">
                                    <option value="3">Employee</option>
                                </select>
                            </div>
                        @endif

                        <div class="form-group">
                            <label for="status_e">Status</label>
                            <select name="status" id="status_e" class="form-control">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="form-group text-center">
                            <input type="submit" class="btn btn-success" value="Update">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('js')
    <script>
        $(document).on('click', '.edit_cat_btn', function() {
            $('#id').val($(this).data('id'));
            $('#name_e').val($(this).data('name'));
            $('#phone_e').val($(this).data('phone'));
            $('#email_e').val($(this).data('email'));
            $('#status_e').val($(this).data('status'));
            $('#old_password').val($(this).data('password'));
            $('#old_role').val($(this).data('role'));
            $('#role_e').val($(this).data('role'));
        });
    </script>
@endsection
