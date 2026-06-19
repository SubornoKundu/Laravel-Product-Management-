@extends('layouts.master')
@section('title', 'Edit Product')
@section('topbar-title', 'Edit Product')

@section('content')

<div class="page-header anim-up">
    <div class="page-title">
        <div class="title-icon"><i class="fas fa-pen"></i></div>
        Edit Product
    </div>
    <a href="{{ route('products.show', $product->id) }}" class="btn btn-outline btn-sm">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:640px;margin:0 auto">
    <div class="card anim-up-1">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-pen-to-square"></i> Product Information</span>
            <span class="badge badge-gray">#{{ $product->id }}</span>
        </div>
        <div class="card-body">

            @if($errors->any())
                <div class="flash-alert" style="background:rgba(239,68,68,0.1);border-color:rgba(239,68,68,0.25);color:#FCA5A5;margin-bottom:20px">
                    <i class="fas fa-circle-exclamation"></i>
                    <ul style="list-style:none;margin:0">
                        @foreach($errors->all() as $e)
                            <li>{{ $e }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.update', $product->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label"><i class="fas fa-tag" style="color:var(--accent-light);margin-right:6px"></i>Product Name</label>
                    <input type="text" name="name" class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                           placeholder="Enter product name" value="{{ old('name', $product->name) }}" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label"><i class="fas fa-folder" style="color:var(--accent-light);margin-right:6px"></i>Category</label>
                    <select name="category_id" class="form-control {{ $errors->has('category_id') ? 'is-invalid' : '' }}" required>
                        <option value="">— Select Category —</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="row row-2">
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-bangladeshi-taka-sign" style="color:var(--accent-light);margin-right:6px"></i>Price (৳)</label>
                        <div class="num-wrap">
                            <input type="number" name="price" class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}"
                                   placeholder="0.00" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>
                            <div class="num-spin">
                                <button type="button" tabindex="-1" onclick="let i=this.closest('.num-wrap').querySelector('input');i.stepUp();i.dispatchEvent(new Event('input'))">▲</button>
                                <button type="button" tabindex="-1" onclick="let i=this.closest('.num-wrap').querySelector('input');i.stepDown();i.dispatchEvent(new Event('input'))">▼</button>
                            </div>
                        </div>
                        @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label"><i class="fas fa-warehouse" style="color:var(--accent-light);margin-right:6px"></i>Stock Qty</label>
                        <div class="num-wrap">
                            <input type="number" name="stock" class="form-control {{ $errors->has('stock') ? 'is-invalid' : '' }}"
                                   placeholder="0" min="0" value="{{ old('stock', $product->stock) }}" required>
                            <div class="num-spin">
                                <button type="button" tabindex="-1" onclick="let i=this.closest('.num-wrap').querySelector('input');i.stepUp();i.dispatchEvent(new Event('input'))">▲</button>
                                <button type="button" tabindex="-1" onclick="let i=this.closest('.num-wrap').querySelector('input');i.stepDown();i.dispatchEvent(new Event('input'))">▼</button>
                            </div>
                        </div>
                        @error('stock') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>

                <hr class="divider">

                <div class="d-flex justify-between align-center">
                    <a href="{{ route('products.show', $product->id) }}" class="btn btn-ghost btn-sm">
                        <i class="fas fa-xmark"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-floppy-disk"></i> Update Product
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
