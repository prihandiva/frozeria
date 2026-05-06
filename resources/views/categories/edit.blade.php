@extends('layouts.app')

@section('title', 'Edit Kategori - Frozeria')

@section('content')
<div class="header">
    <h1>Edit Kategori</h1>
</div>

<div class="panel" style="width: 100%;">
    <form action="{{ route('categories.update', $category->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="name">Nama Kategori <span style="color: var(--danger);">*</span></label>
            <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required>
            @error('name')
                <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $category->description) }}</textarea>
            @error('description')
                <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Perbarui Kategori</button>
            <a href="{{ route('categories.index') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
