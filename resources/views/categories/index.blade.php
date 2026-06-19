@extends('layouts.master')
@section('title', 'Categories')
@section('topbar-title', 'Category List')

@section('content')

<div class="page-header anim-up">
    <div class="page-title">
        <div class="title-icon"><i class="fas fa-folder-open"></i></div>
        Category List
    </div>
    <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Add Category
    </a>
</div>

@if(session('success'))
    <div class="flash-alert anim-up" style="background:rgba(34,197,94,0.1);border-color:rgba(34,197,94,0.25);color:#86efac;margin-bottom:20px">
        <i class="fas fa-circle-check"></i> {{ session('success') }}
    </div>
@endif

<div class="card anim-up-1">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-table-list"></i> All Categories</span>
        <span class="badge badge-indigo">Total: {{ $categories->count() }}</span>
    </div>
    <div class="table-wrap">
        @if($categories->isEmpty())
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-folder-open"></i></div>
                <p>No categories yet</p>
                <a href="{{ route('categories.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Add First Category
                </a>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category Name</th>
                        <th>Products</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categories as $i => $cat)
                    <tr>
                        <td class="td-muted">{{ $i + 1 }}</td>
                        <td class="fw-600">
                            <i class="fas fa-folder" style="color:var(--accent-light);margin-right:6px"></i>
                            {{ $cat->name }}
                        </td>
                        <td>
                            <span class="badge badge-indigo">{{ $cat->products_count }}</span>
                        </td>
                        <td class="td-muted">{{ \Carbon\Carbon::parse($cat->created_at)->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('categories.edit', $cat->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-pen"></i> Edit
                                </a>
                                <form action="{{ route('categories.destroy', $cat->id) }}" method="POST"
                                      onsubmit="return confirm('Delete category \'{{ addslashes($cat->name) }}\'?\n\nThis will also delete all {{ $cat->products_count }} product(s) in this category!')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>

@endsection
