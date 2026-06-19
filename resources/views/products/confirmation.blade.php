@extends('layouts.master')
@section('title', 'Product Created')
@section('topbar-title', 'Confirmation')

@section('content')

<div class="page-header anim-up">
    <div class="page-title">
        <div class="title-icon" style="background:rgba(16,185,129,0.15);border-color:rgba(16,185,129,0.25)"><i class="fas fa-circle-check" style="color:var(--success)"></i></div>
        Product Created
    </div>
</div>

<div style="max-width:600px;margin:0 auto">

    <div class="card anim-up-1" style="border-color:rgba(16,185,129,0.25)">
        <div class="card-header" style="border-color:rgba(16,185,129,0.15)">
            <span class="card-title"><i class="fas fa-clipboard-check" style="color:var(--success)"></i> Submitted Product Info</span>
            <span class="badge badge-success"><i class="fas fa-check"></i> Saved</span>
        </div>
        <div class="card-body">
            <div class="info-row">
                <div class="info-label">Product ID</div>
                <div class="info-value"><span class="badge badge-gray">#{{ $submittedProduct['id'] }}</span></div>
            </div>
            <div class="info-row">
                <div class="info-label">Name</div>
                <div class="info-value fw-700">{{ $submittedProduct['name'] }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Category</div>
                <div class="info-value"><span class="badge badge-indigo">{{ $submittedProduct['category_name'] ?? 'N/A' }}</span></div>
            </div>
            <div class="info-row">
                <div class="info-label">Price</div>
                <div class="info-value fw-600 text-cyan">৳ {{ number_format($submittedProduct['price'], 2) }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Stock</div>
                <div class="info-value">{{ $submittedProduct['stock'] }} units</div>
            </div>
            <div class="info-row">
                <div class="info-label">Saved At</div>
                <div class="info-value td-muted">{{ \Carbon\Carbon::parse($submittedProduct['created_at'])->format('d M Y, h:i A') }}</div>
            </div>
        </div>
    </div>

    <div class="card anim-up-2 mt-2" style="background:rgba(6,182,212,0.05);border-color:rgba(6,182,212,0.15)">
        <div class="card-body d-flex gap-2 align-center" style="padding:14px 20px">
            <i class="fas fa-file-lines text-cyan"></i>
            <span class="text-muted text-small">Data written to <code style="background:rgba(255,255,255,0.06);padding:1px 6px;border-radius:4px;color:var(--cyan)">storage/logs/laravel.log</code></span>
        </div>
    </div>

    <div class="d-flex justify-between align-center mt-2" style="margin-top:20px">
        <a href="{{ route('products.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Add Another
        </a>
        <a href="{{ route('products.index') }}" class="btn btn-ghost btn-sm">
            <i class="fas fa-list-ul"></i> View All Products
        </a>
    </div>
</div>

@endsection
