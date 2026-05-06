@extends('layouts.app')

@section('title', 'Detail Barang - Frozeria')

@section('content')
<div class="header">
    <h1>Detail Barang</h1>
    <a href="{{ route('dashboard') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
</div>

<div class="panel">
    <div style="display: flex; gap: 30px; flex-wrap: wrap;">
        <!-- Photo section -->
        <div style="flex: 0 0 300px;">
            @if($product->photo)
                <img src="{{ asset('storage/' . $product->photo) }}" alt="{{ $product->name }}" style="width: 100%; border-radius: 10px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
            @else
                <div style="width: 100%; height: 300px; background-color: #f1f5f9; display:flex; flex-direction: column; align-items:center; justify-content:center; border-radius: 10px; color: #94a3b8; border: 2px dashed #cbd5e1;">
                    <i class="fas fa-image" style="font-size: 48px; margin-bottom: 15px;"></i>
                    <p>Tidak ada foto</p>
                </div>
            @endif
        </div>

        <!-- Detail section -->
        <div style="flex: 1; min-width: 300px;">
            <h2 style="font-size: 28px; margin-bottom: 10px; color: var(--text-main);">{{ $product->name }}</h2>
            <div style="margin-bottom: 20px;">
                <span class="badge" style="background-color: #e0f2fe; color: #0369a1; border: 1px solid #bae6fd; font-size: 14px; padding: 6px 12px;">
                    <i class="fas fa-tag"></i> Kategori: {{ $product->category->name }}
                </span>
            </div>

            <div style="background-color: #f8fafc; padding: 20px; border-radius: 8px; border: 1px solid var(--border-color); margin-bottom: 25px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color);">
                    <div>
                        <div style="color: var(--text-muted); font-size: 14px;">Stok Tersedia</div>
                        <div style="font-size: 20px; font-weight: 700;">
                            @if($product->stock == 0)
                                <span style="color: var(--danger);">Habis (0)</span>
                            @elseif($product->stock <= $product->minimum_stock)
                                <span style="color: var(--warning);">{{ $product->stock }} {{ $product->unit }} (Menipis)</span>
                            @else
                                <span style="color: var(--success);">{{ $product->stock }} {{ $product->unit }}</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <div style="color: var(--text-muted); font-size: 14px;">Stok Minimum</div>
                        <div style="font-size: 18px; font-weight: 600;">{{ $product->minimum_stock }} {{ $product->unit }}</div>
                    </div>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px; padding-bottom: 15px; border-bottom: 1px solid var(--border-color);">
                    <div>
                        <div style="color: var(--text-muted); font-size: 14px;">Harga Beli</div>
                        <div style="font-size: 18px; font-weight: 600; color: var(--text-main);">
                            Rp {{ number_format($product->purchase_price, 0, ',', '.') }}
                        </div>
                    </div>
                    <div>
                        <div style="color: var(--text-muted); font-size: 14px;">Harga Jual</div>
                        <div style="font-size: 20px; font-weight: 700; color: var(--primary-dark);">
                            Rp {{ number_format($product->selling_price, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div>
                        <div style="color: var(--text-muted); font-size: 14px;">Berat / Ukuran</div>
                        <div style="font-size: 16px; font-weight: 500;">{{ $product->weight_size ?: '-' }}</div>
                    </div>
                    <div>
                        <div style="color: var(--text-muted); font-size: 14px;">Lokasi Simpan</div>
                        <div style="font-size: 16px; font-weight: 500;">{{ $product->storage_location ?: '-' }}</div>
                    </div>
                </div>
            </div>

            <div style="margin-bottom: 30px;">
                <h3 style="font-size: 16px; margin-bottom: 10px; color: var(--text-main); border-bottom: 2px solid var(--border-color); padding-bottom: 5px; display: inline-block;">Deskripsi Produk</h3>
                <p style="color: var(--text-muted); line-height: 1.6; white-space: pre-line;">
                    {{ $product->description ?: 'Tidak ada deskripsi untuk barang ini.' }}
                </p>
            </div>

            <div style="display: flex; gap: 15px;">
                <a href="{{ route('products.edit', $product->id) }}" class="btn btn-warning"><i class="fas fa-edit"></i> Edit Barang</a>
                <button type="button" class="btn btn-danger" onclick="confirmDelete('{{ route('products.destroy', $product->id) }}', '{{ $product->name }}')"><i class="fas fa-trash"></i> Hapus Barang</button>
            </div>
        </div>
    </div>
</div>
@endsection
