@extends('layouts.master')
@section('title', $product->name)
@section('topbar-title', 'Product Details')

@section('content')

<div class="page-header anim-up">
    <div class="page-title">
        <div class="title-icon"><i class="fas fa-box-open"></i></div>
        Product Details
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('products.api', $product->id) }}" target="_blank" class="btn btn-ghost btn-sm">
            <i class="fas fa-code"></i> JSON
        </a>
        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm">
            <i class="fas fa-pen"></i> Edit
        </a>
        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
              onsubmit="return confirm('Delete product \'{{ addslashes($product->name) }}\'?\nThis action cannot be undone.')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger btn-sm">
                <i class="fas fa-trash"></i> Delete
            </button>
        </form>
        <a href="{{ route('products.index') }}" class="btn btn-outline btn-sm">
            <i class="fas fa-arrow-left"></i> Back
        </a>
    </div>
</div>

@if(session('success'))
    <div class="flash-alert anim-up" style="background:rgba(34,197,94,0.1);border-color:rgba(34,197,94,0.25);color:#86efac;margin-bottom:20px">
        <i class="fas fa-circle-check"></i> {{ session('success') }}
    </div>
@endif

<div class="row row-2">
    <div class="card anim-up-1">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-circle-info"></i> Product Info</span>
            <span class="badge badge-indigo">#{{ $product->id }}</span>
        </div>
        <div class="card-body">
            <div class="info-row">
                <div class="info-label">Name</div>
                <div class="info-value fw-700">{{ $product->name }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Category</div>
                <div class="info-value"><span class="badge badge-indigo">{{ $product->category->name }}</span></div>
            </div>
            <div class="info-row">
                <div class="info-label">Price</div>
                <div class="info-value fw-600 text-cyan" style="font-size:20px">৳ {{ number_format($product->price, 2) }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Stock</div>
                <div class="info-value">
                    @if($product->stock > 10)
                        <span class="badge badge-success"><i class="fas fa-check"></i> {{ $product->stock }} units</span>
                    @elseif($product->stock > 0)
                        <span class="badge badge-warning"><i class="fas fa-triangle-exclamation"></i> {{ $product->stock }} (Low)</span>
                    @else
                        <span class="badge badge-danger"><i class="fas fa-xmark"></i> Out of Stock</span>
                    @endif
                </div>
            </div>
            <div class="info-row">
                <div class="info-label">Created</div>
                <div class="info-value td-muted">{{ $product->created_at->format('d M Y, h:i A') }}</div>
            </div>
            <div class="info-row">
                <div class="info-label">Updated</div>
                <div class="info-value td-muted">{{ $product->updated_at->format('d M Y, h:i A') }}</div>
            </div>
        </div>
    </div>

    <div class="card anim-up-2">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-tags"></i> More in "{{ $product->category->name }}"</span>
        </div>
        <div class="card-body" style="padding:0">
            @php $siblings = $product->category->products->where('id','!=',$product->id); @endphp
            @if($siblings->isEmpty())
                <div class="empty-state" style="padding:40px 20px">
                    <div class="empty-icon" style="width:44px;height:44px;font-size:18px"><i class="fas fa-inbox"></i></div>
                    <p>No other products in this category</p>
                </div>
            @else
                <ul style="list-style:none">
                    @foreach($siblings as $s)
                    <li style="border-bottom:1px solid var(--border)">
                        <a href="{{ route('products.show', $s->id) }}" style="display:flex;justify-content:space-between;align-items:center;padding:13px 20px;text-decoration:none;transition:background var(--t)" onmouseover="this.style.background='var(--bg-hover)'" onmouseout="this.style.background=''">
                            <span style="color:var(--text-1);font-weight:500;font-size:13.5px">{{ $s->name }}</span>
                            <span class="text-cyan fw-600" style="font-size:13px">৳ {{ number_format($s->price,2) }}</span>
                        </a>
                    </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </div>
</div>

@endsection
