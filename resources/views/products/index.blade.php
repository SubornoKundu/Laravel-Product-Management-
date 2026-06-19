@extends('layouts.master')
@section('title', 'Products')
@section('topbar-title', 'Product List')

@section('content')

<div class="page-header anim-up">
    <div class="page-title">
        <div class="title-icon"><i class="fas fa-boxes-stacked"></i></div>
        Product List
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Add Product
    </a>
</div>

@if(session('success'))
    <div class="flash-alert anim-up" style="background:rgba(34,197,94,0.1);border-color:rgba(34,197,94,0.25);color:#86efac;margin-bottom:20px">
        <i class="fas fa-circle-check"></i> {{ session('success') }}
    </div>
@endif

<div class="card mb-4 anim-up-1">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-magnifying-glass"></i> Search & Filter</span>
    </div>
    <div class="card-body">
        <form action="{{ route('products.search') }}" method="GET">
            <div class="d-flex gap-3 flex-wrap">
                <div class="input-group" style="flex:1;min-width:220px">
                    <input type="text" name="search" class="form-control"
                           placeholder="Search by product name..."
                           value="{{ request('search') }}">
                    <button class="btn btn-primary btn-sm" type="submit" style="border-radius:var(--r)">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
                <select name="sort" class="form-control" style="max-width:200px" onchange="this.form.submit()">
                    <option value="">Sort by Name</option>
                    <option value="asc"  {{ request('sort')==='asc'  ? 'selected' : '' }}>Price: Low → High</option>
                    <option value="desc" {{ request('sort')==='desc' ? 'selected' : '' }}>Price: High → Low</option>
                </select>
                @if(request('search') || request('sort'))
                    <a href="{{ route('products.index') }}" class="btn btn-ghost btn-sm">
                        <i class="fas fa-xmark"></i> Clear
                    </a>
                @endif
            </div>
        </form>
    </div>
</div>

<div class="card anim-up-2">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-table-list"></i> All Products</span>
        <div class="d-flex gap-2 align-center">
            <span class="badge badge-indigo">DB Total: {{ $totalCount }}</span>
            @if(isset($filteredCount) && $filteredCount !== $totalCount)
                <span class="badge badge-cyan">Showing: {{ $filteredCount }}</span>
            @endif
        </div>
    </div>
    <div class="table-wrap">
        @if($products->isEmpty())
            <div class="empty-state">
                <div class="empty-icon"><i class="fas fa-box-open"></i></div>
                <p>No products found</p>
                <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add First Product</a>
            </div>
        @else
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                        <th>Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $i => $p)
                    <tr>
                        <td class="td-muted">{{ $i + 1 }}</td>
                        <td class="fw-600">{{ $p->name }}</td>
                        <td><span class="badge badge-indigo">{{ $p->category_name }}</span></td>
                        <td class="text-cyan fw-600">৳ {{ number_format($p->price, 2) }}</td>
                        <td>
                            @if($p->stock > 10)
                                <span class="badge badge-success"><i class="fas fa-circle" style="font-size:6px"></i> {{ $p->stock }}</span>
                            @elseif($p->stock > 0)
                                <span class="badge badge-warning"><i class="fas fa-circle" style="font-size:6px"></i> {{ $p->stock }}</span>
                            @else
                                <span class="badge badge-danger">Out of Stock</span>
                            @endif
                        </td>
                        <td class="td-muted">{{ \Carbon\Carbon::parse($p->created_at)->format('d M Y') }}</td>
                        <td>
                            <div class="d-flex gap-2">
                                <a href="{{ route('products.show', $p->id) }}" class="btn btn-info-sm btn-sm">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('products.edit', $p->id) }}" class="btn btn-warning btn-sm">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('products.destroy', $p->id) }}" method="POST"
                                      onsubmit="return confirm('Delete product \'{{ addslashes($p->name) }}\'?\nThis action cannot be undone.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i>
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
