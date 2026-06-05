@extends('backEnd.admin.layouts.master')

@section('title')
    Customers
@endsection

@php
    $data = $data ?? [];
@endphp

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

        .customer-name {
            font-weight: 600;
            color: #333;
        }

        .customer-info {
            font-size: 13px;
            color: #777;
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
                        <h3 class="mb-0">Customers</h3>

                        <small class="text-muted">
                            Manage all customers from here
                        </small>
                    </div>

                </div>

                {{-- CARD --}}
                <div class="card">

                    {{-- SEARCH --}}
                    <div class="card-body border-bottom">

                        <div class="d-flex justify-content-end">

                            <form action="" class="d-flex flex-md-row flex-column align-items-end">

                                <input type="text" class="form-control search-input mb-md-0 mb-2 mr-md-2" name="query"
                                    placeholder="Search customer..." value="{{ request()->query('query') }}">

                                <div class="d-flex">

                                    <button class="btn btn-info mr-2" type="submit">

                                        <i class="fa fa-search"></i>
                                        Search

                                    </button>

                                    <a href="{{ route('admin.customers') }}" class="btn btn-dark">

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
                                    <th class="text-left">Customer</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th class="text-left">Address</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($data as $key => $item)
                                    <tr>

                                        <td>
                                            {{ method_exists($data, 'firstItem') ? $data->firstItem() + $key : $key + 1 }}
                                        </td>

                                        <td class="text-left">

                                            <div class="customer-name">
                                                {{ $item->name ?? 'N/A' }}
                                            </div>

                                        </td>

                                        <td>

                                            @if ($item->phone)
                                                <span class="badge badge-light">
                                                    {{ $item->phone }}
                                                </span>
                                            @else
                                                <span class="text-muted">
                                                    N/A
                                                </span>
                                            @endif

                                        </td>

                                        <td>

                                            @if ($item->email)
                                                <span class="customer-info">
                                                    {{ $item->email }}
                                                </span>
                                            @else
                                                <span class="text-muted">
                                                    N/A
                                                </span>
                                            @endif

                                        </td>

                                        <td class="text-left">

                                            @if ($item->address)
                                                {{ $item->address }}
                                            @else
                                                <span class="text-muted">
                                                    No Address
                                                </span>
                                            @endif

                                        </td>

                                    </tr>

                                @empty

                                    <tr>

                                        <td colspan="5" class="text-center text-danger font-weight-bold py-4">

                                            No Customer Found!

                                        </td>

                                    </tr>
                                @endforelse

                            </tbody>

                        </table>

                        {{-- PAGINATION --}}
                        @if (method_exists($data, 'links'))
                            <div class="mt-3">

                                {{ $data->links() }}

                            </div>
                        @endif

                    </div>

                </div>

            </div>

        </div>
    </div>
@endsection

@section('js')
@endsection
