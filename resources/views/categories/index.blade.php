@extends('layouts.app')

@section('title', 'Kategori - Frozeria')

@section('content')
<div class="header">
    <h1>Kategori Barang</h1>
</div>

<div class="panel">
    <div class="toolbar" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        <a href="{{ route('categories.create') }}" class="btn btn-primary"><i class="fas fa-plus"></i> Tambah Kategori</a>
        
        <form action="{{ route('categories.index') }}" method="GET" style="display: flex;">
            <input type="text" name="search" placeholder="Cari kategori..." value="{{ request('search') }}" style="border-radius: 6px 0 0 6px; width: 250px;">
            <button type="submit" class="btn btn-secondary" style="border-radius: 0 6px 6px 0; border: 1px solid var(--border-color); border-left: none;">
                <i class="fas fa-search"></i>
            </button>
        </form>
    </div>

    <div style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th style="text-align: center;">Jumlah Barang</th>
                    <th style="text-align: right; width: 200px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $index => $category)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td style="font-weight: 500;">{{ $category->name }}</td>
                    <td style="color: var(--text-muted);">{{ $category->description ?: '-' }}</td>
                    <td style="text-align: center;">
                        <span class="badge" style="background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;">
                            {{ $category->products_count }} Barang
                        </span>
                    </td>
                    <td style="text-align: right;">
                        <a href="{{ route('categories.edit', $category->id) }}" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i> Edit</a>
                        <button type="button" class="btn btn-danger btn-sm" onclick="confirmDelete('{{ route('categories.destroy', $category->id) }}', '{{ $category->name }}')" title="Hapus"><i class="fas fa-trash"></i> Hapus</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 30px; color: var(--text-muted);">
                        <p>Belum ada data kategori.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
