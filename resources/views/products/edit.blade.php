@extends('layouts.app')

@section('title', 'Edit Barang - Frozeria')

@section('content')
<div class="header">
    <h1>Edit Barang</h1>
</div>

<div class="panel" style="width: 100%;">
    <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div class="form-group">
                <label for="name">Nama Barang <span style="color: var(--danger);">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                @error('name')
                    <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="category_id">Kategori <span style="color: var(--danger);">*</span></label>
                <select id="category_id" name="category_id" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="stock">Stok Saat Ini <span style="color: var(--danger);">*</span></label>
                <input type="number" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" min="0" required>
                @error('stock')
                    <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="minimum_stock">Stok Minimum (Batas Restock) <span style="color: var(--danger);">*</span></label>
                <input type="number" id="minimum_stock" name="minimum_stock" value="{{ old('minimum_stock', $product->minimum_stock) }}" min="0" required>
                @error('minimum_stock')
                    <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="unit">Satuan</label>
                <input type="text" id="unit" name="unit" value="{{ old('unit', $product->unit) }}" placeholder="Contoh: pcs, kg, box">
                @error('unit')
                    <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="weight_size">Berat / Ukuran</label>
                <input type="text" id="weight_size" name="weight_size" value="{{ old('weight_size', $product->weight_size) }}" placeholder="Contoh: 500 gram">
                @error('weight_size')
                    <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="purchase_price">Harga Beli (Rp)</label>
                <input type="number" id="purchase_price" name="purchase_price" value="{{ old('purchase_price', $product->purchase_price) }}" min="0">
                @error('purchase_price')
                    <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="selling_price">Harga Jual (Rp)</label>
                <input type="number" id="selling_price" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}" min="0">
                @error('selling_price')
                    <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group" style="grid-column: span 2;">
                <label for="storage_location">Lokasi Simpan</label>
                <input type="text" id="storage_location" name="storage_location" value="{{ old('storage_location', $product->storage_location) }}" placeholder="Contoh: Freezer A1">
                @error('storage_location')
                    <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="photo">Ganti Foto Barang</label>
            @if($product->photo)
                <div style="margin-bottom: 10px;">
                    <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->name }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 6px; border: 1px solid var(--border-color);">
                </div>
            @endif
            <input type="file" id="photo" name="photo" accept="image/*" style="padding: 6px 15px; background: #f8fafc;">
            <small style="color: var(--text-muted); display: block; margin-top: 5px;">Kosongkan jika tidak ingin mengubah foto.</small>
            @error('photo')
                <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div class="form-group">
            <label for="description">Deskripsi Barang</label>
            <textarea id="description" name="description" rows="4">{{ old('description', $product->description) }}</textarea>
            @error('description')
                <div style="color: var(--danger); font-size: 12px; margin-top: 5px;">{{ $message }}</div>
            @enderror
        </div>

        <div style="margin-top: 30px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn-warning"><i class="fas fa-save"></i> Perbarui Barang</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection
