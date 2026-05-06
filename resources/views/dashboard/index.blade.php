@extends('layouts.app')

@section('title', 'Dashboard - Frozeria')

@section('content')
<div class="header">
    <h1>Dashboard</h1>
</div>

<div class="card-container">
    <div class="card">
        <div class="card-icon icon-blue">
            <i class="fas fa-box"></i>
        </div>
        <div class="card-info">
            <h3>Total Barang</h3>
            <p>{{ $totalProducts }}</p>
        </div>
    </div>
    <div class="card">
        <div class="card-icon icon-yellow">
            <i class="fas fa-exclamation-circle"></i>
        </div>
        <div class="card-info">
            <h3>Stok Menipis</h3>
            <p>{{ $lowStock }}</p>
        </div>
    </div>
    <div class="card">
        <div class="card-icon icon-red">
            <i class="fas fa-times-circle"></i>
        </div>
        <div class="card-info">
            <h3>Stok Habis</h3>
            <p>{{ $outOfStock }}</p>
        </div>
    </div>
</div>

<div class="panel">
    <div class="toolbar">
        <div class="toolbar-group">
            <a href="{{ route('products.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Barang</a>
        </div>
        
        <form action="{{ route('dashboard') }}" method="GET" class="toolbar-group">
            <select name="category" onchange="this.form.submit()" style="width: 200px;">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <div style="display: flex;">
                <input type="text" name="search" placeholder="Cari nama barang..." value="{{ request('search') }}" style="border-radius: 6px 0 0 6px;">
                <button type="submit" class="btn btn-secondary" style="border-radius: 0 6px 6px 0; border: 1px solid var(--border-color); border-left: none;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Foto</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Harga Jual</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $index => $product)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        @if($product->photo)
                            <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->name }}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                        @else
                            <div style="width: 50px; height: 50px; background-color: #e2e8f0; display:flex; align-items:center; justify-content:center; border-radius: 4px; color: #94a3b8;">
                                <i class="fas fa-image"></i>
                            </div>
                        @endif
                    </td>
                    <td style="font-weight: 500;">
                        {{ $product->name }}
                        @if($product->stock > 0 && $product->stock <= $product->minimum_stock)
                            <i class="fas fa-exclamation-triangle" style="color: var(--warning); margin-left: 5px;" title="Stok mencapai batas minimum ({{ $product->minimum_stock }}) - Butuh Restock"></i>
                        @endif
                    </td>
                    <td><span class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;">{{ $product->category->name }}</span></td>
                    <td>
                        @if($product->stock == 0)
                            <span class="badge badge-danger">Habis (0)</span>
                        @elseif($product->stock <= $product->minimum_stock)
                            <span class="badge badge-warning">{{ $product->stock }} {{ $product->unit }} (Menipis)</span>
                        @else
                            <span class="badge badge-success">{{ $product->stock }} {{ $product->unit }}</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($product->selling_price, 0, ',', '.') }}</td>
                    <td style="text-align: right; white-space: nowrap;">
                        <a href="{{ route('products.show', $product->id) }}" class="btn btn-secondary btn-sm" title="Detail"><i class="fas fa-eye"></i> Detail</a>
                        <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ route('products.destroy', $product->id) }}', '{{ $product->name }}')" title="Hapus"><i class="fas fa-trash"></i> Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 30px; color: var(--text-muted);">
                        <i class="fas fa-inbox" style="font-size: 48px; margin-bottom: 15px; color: #cbd5e1;"></i>
                        <p>Tidak ada data barang ditemukan.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
