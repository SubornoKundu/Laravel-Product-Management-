@extends('layouts.master')
@section('title', 'Edit Category')
@section('topbar-title', 'Edit Category')

@section('content')

<div class="page-header anim-up">
    <div class="page-title">
        <div class="title-icon"><i class="fas fa-pen"></i></div>
        Edit Category
    </div>
    <a href="{{ route('categories.index') }}" class="btn btn-outline btn-sm">
        <i class="fas fa-arrow-left"></i> Back
    </a>
</div>

<div style="max-width:520px;margin:0 auto">
    <div class="card anim-up-1">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-pen-to-square"></i> Edit Category</span>
            <span class="badge badge-gray">#{{ $category->id }}</span>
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

            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label">
                        <i class="fas fa-folder" style="color:var(--accent-light);margin-right:6px"></i>Category Name
                    </label>
                    <input
                        type="text"
                        name="name"
                        class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}"
                        placeholder="e.g. Electronics, Clothing, Books..."
                        value="{{ old('name', $category->name) }}"
                        autofocus
                        required
                    >
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr class="divider">

                <div class="d-flex justify-between align-center">
                    <a href="{{ route('categories.index') }}" class="btn btn-ghost btn-sm">
                        <i class="fas fa-xmark"></i> Cancel
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-floppy-disk"></i> Update Category
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
