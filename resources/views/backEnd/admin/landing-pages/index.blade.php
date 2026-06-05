@extends('backEnd.admin.layouts.master')

@section('title', 'Landing Pages')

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

        .table td,
        .table th {
            vertical-align: middle !important;
        }

        .badge {
            padding: 6px 10px;
            border-radius: 5px;
            font-size: 12px;
        }

        .page-title {
            font-weight: 600;
            color: #333;
        }

        .page-info {
            font-size: 13px;
            color: #777;
        }

        .thumb-img {
            border-radius: 6px;
            object-fit: cover;
        }

        .btn {
            border-radius: 6px;
        }
    </style>
@endsection

@section('body')

    <div class="dashboard-wrapper">
        <div class="container-fluid dashboard-content">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center mb-3">

                <div>
                    <h3 class="mb-0 page-title">Landing Pages</h3>
                    <small class="page-info">Manage all landing pages from here</small>
                </div>

                <a href="{{ route('admin.landing.pages.create') }}" class="btn btn-success btn-sm">
                    <i class="fas fa-plus"></i> Add Page
                </a>

            </div>

            {{-- CARD --}}
            <div class="card">

                <div class="card-body table-responsive">

                    <table class="table table-bordered table-hover text-center">

                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th class="text-left">Title</th>
                                <th>Theme</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($pages as $key => $page)
                                <tr>

                                    <td>{{ $key + 1 }}</td>

                                    {{-- IMAGE --}}
                                    <td>
                                        @if ($page->theme && $page->theme->imageFile)
                                            <img src="{{ asset($page->theme->imageFile->file_url) }}" width="70"
                                                height="50" class="thumb-img">
                                        @else
                                            <span class="text-muted">No Image</span>
                                        @endif
                                    </td>

                                    {{-- TITLE --}}
                                    <td class="text-left">
                                        <div class="font-weight-bold">
                                            <a href="{{ route('landing-theme.home', $page->slug) }}" target="_blank">
                                                {{ $page->title }}
                                            </a>
                                        </div>
                                    </td>

                                    {{-- THEME --}}
                                    <td>
                                        {{ $page->theme->title ?? '-' }}
                                    </td>

                                    {{-- STATUS --}}
                                    <td>
                                        <span class="badge {{ $page->status ? 'badge-success' : 'badge-danger' }}">
                                            {{ $page->status ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>

                                    {{-- ACTIONS --}}
                                    <td>

                                        <a href="{{ route('admin.landing.pages.customize', $page->slug) }}"
                                            class="btn btn-primary btn-sm mb-1" target="_blank">
                                            <i class="fas fa-paint-brush"></i>
                                        </a>

                                        <a href="{{ route('admin.landing.pages.edit', $page->id) }}"
                                            class="btn btn-info btn-sm mb-1">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <!--<a href="{{ route('admin.landing.pages.delete', $page->id) }}"
                                            class="btn btn-danger btn-sm mb-1"
                                            onclick="return confirm('Delete this page?')">
                                            <i class="fas fa-trash"></i>
                                        </a>-->

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center text-danger font-weight-bold py-4">
                                        No Landing Pages Found
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

        </div>
    </div>

@endsection
