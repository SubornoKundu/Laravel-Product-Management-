@extends('layouts.master')
@section('title', 'Dashboard')
@section('topbar-title', 'Dashboard')

@section('content')

<div class="page-header anim-up">
    <div class="page-title">
        <div class="title-icon"><i class="fas fa-gauge-high"></i></div>
        Dashboard
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
        <i class="fas fa-plus"></i> Add Product
    </a>
</div>

<div class="row row-3 mb-4">
    <div class="stat-card anim-up-1">
        <div class="stat-card-inner">
            <div class="stat-icon indigo"><i class="fas fa-folder-open"></i></div>
            <div class="stat-label">Total Categories</div>
            <div class="stat-value">{{ $totalCategories }}</div>
        </div>
    </div>
    <div class="stat-card anim-up-2">
        <div class="stat-card-inner">
            <div class="stat-icon cyan"><i class="fas fa-boxes-stacked"></i></div>
            <div class="stat-label">Total Products</div>
            <div class="stat-value">{{ $totalProducts }}</div>
        </div>
    </div>
    <div class="stat-card anim-up-3">
        <div class="stat-card-inner">
            <div class="stat-icon purple"><i class="fas fa-warehouse"></i></div>
            <div class="stat-label">Total Stock</div>
            <div class="stat-value">{{ number_format($totalStock) }}</div>
        </div>
    </div>
</div>

<div class="row row-3-1">
    <div class="card anim-up-3">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-clock-rotate-left"></i> Latest 5 Products</span>
            <a href="{{ route('products.index') }}" class="btn btn-ghost btn-sm">View All</a>
        </div>
        <div class="table-wrap">
            @if($latestProducts->isEmpty())
                <div class="empty-state">
                    <div class="empty-icon"><i class="fas fa-box-open"></i></div>
                    <p>No products yet</p>
                    <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Add First Product</a>
                </div>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($latestProducts as $p)
                        <tr>
                            <td>
                                <a href="{{ route('products.show', $p->id) }}" style="color:var(--text-1);text-decoration:none;font-weight:600;">
                                    {{ $p->name }}
                                </a>
                            </td>
                            <td><span class="badge badge-indigo">{{ $p->category->name }}</span></td>
                            <td class="text-cyan fw-600">৳ {{ number_format($p->price, 2) }}</td>
                            <td>
                                @if($p->stock > 10)
                                    <span class="badge badge-success">{{ $p->stock }}</span>
                                @elseif($p->stock > 0)
                                    <span class="badge badge-warning">{{ $p->stock }}</span>
                                @else
                                    <span class="badge badge-danger">0</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <div class="card anim-up-4">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-sitemap"></i> Categories</span>
        </div>
        <div class="card-body">
            @foreach($categoriesWithProducts as $cat)
            <div style="margin-bottom:18px">
                <div class="d-flex justify-between align-center mb-2">
                    <span style="font-size:13px;font-weight:600;color:var(--text-1)">{{ $cat->name }}</span>
                    <span class="badge badge-indigo">{{ $cat->products->count() }}</span>
                </div>
                @php $pct = $totalProducts > 0 ? round($cat->products->count() / $totalProducts * 100) : 0; @endphp
                <div class="progress-bar-wrap">
                    <div class="progress-bar" style="width:{{ $pct }}%"></div>
                </div>
                <div class="text-small text-muted mt-2">{{ $pct }}% of total &middot; Stock: {{ $cat->products->sum('stock') }}</div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
