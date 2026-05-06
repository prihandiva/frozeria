@extends('layouts.app')

@section('title', 'Bantuan - Frozeria')

@section('content')
<div class="header">
    <h1>Bantuan & Panduan Penggunaan</h1>
</div>

<div class="panel">
    <style>
        .step-container {
            display: flex;
            flex-direction: column;
            gap: 20px;
            position: relative;
        }
        .step-container::before {
            content: '';
            position: absolute;
            left: 30px;
            top: 20px;
            bottom: 20px;
            width: 2px;
            background-color: var(--border-color);
            z-index: 0;
        }
        .step-card {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            border: 1px solid var(--border-color);
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .step-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
            border-color: var(--sidebar-active);
        }
        .step-number {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: var(--sidebar-active);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: 700;
            flex-shrink: 0;
            box-shadow: 0 0 0 5px white, 0 0 0 6px var(--border-color);
        }
        .step-content h3 {
            margin-bottom: 8px;
            color: var(--text-main);
            font-size: 18px;
        }
        .step-content p {
            color: var(--text-muted);
            line-height: 1.6;
            font-size: 14px;
        }
    </style>

    <div style="margin-bottom: 30px;">
        <h2 style="font-size: 20px; margin-bottom: 15px; color: var(--primary-dark);"><i class="fas fa-info-circle"></i> Tentang Frozeria Stok Opname</h2>
        <p style="color: var(--text-main); line-height: 1.6;">
            Sistem Frozeria Stok Opname adalah aplikasi berbasis web yang digunakan untuk memanajemen data stok makanan beku secara akurat. Sistem ini membantu pencatatan barang masuk/keluar, pelacakan stok minimum, dan pengelolaan kategori.
        </p>
    </div>

    <div style="margin-bottom: 40px;">
        <h2 style="font-size: 20px; margin-bottom: 25px; color: var(--primary-dark);"><i class="fas fa-book"></i> Alur Panduan Penggunaan</h2>
        
        <div class="step-container">
            <div class="step-card">
                <div class="step-number">1</div>
                <div class="step-content">
                    <h3>Membuat Kategori Baru</h3>
                    <p>Langkah pertama sebelum menambahkan barang adalah memastikan kategorinya sudah tersedia. Buka menu <strong>"Kategori"</strong> di sidebar kiri, lalu klik <strong>"Tambah Kategori"</strong>. Anda bisa mengelola daftar kategori beserta pencarian datanya di halaman ini.</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">2</div>
                <div class="step-content">
                    <h3>Pencatatan Barang Baru & Harga</h3>
                    <p>Setelah kategori terbuat, buka <strong>"Dashboard"</strong> dan klik <strong>"Tambah Barang"</strong>. Isikan informasi lengkap mulai dari nama, foto, harga beli & jual, hingga lokasi penyimpanan. Pastikan juga mengatur <strong>Stok Minimum</strong> sebagai batas acuan restock!</p>
                </div>
            </div>

            <div class="step-card">
                <div class="step-number">3</div>
                <div class="step-content">
                    <h3>Pantau & Kelola Stok (Dashboard)</h3>
                    <p>Pantau ringkasan total barang, stok menipis, dan stok habis melalui *Card Statistik* di atas. Tabel barang akan menampilkan icon peringatan (⚠️) secara otomatis jika ada barang yang jumlah stoknya sudah mencapai batas minimum. Gunakan menu *Edit* untuk memperbarui jumlah stok yang tersedia.</p>
                </div>
            </div>
        </div>
    </div>

    <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 40px 0;">

    <div style="background-color: #f1f5f9; padding: 25px; border-radius: 10px; border: 1px dashed #cbd5e1;">
        <h2 style="font-size: 18px; margin-bottom: 20px; color: var(--text-main); text-align: center;">Dibuat untuk Sertikom JTI Mei 2026 oleh :</h2>
        
        <div style="display: grid; grid-template-columns: auto 1fr; gap: 15px 20px; max-width: 500px; margin: 0 auto;">
            <div style="font-weight: 600; color: var(--text-muted);">Nama</div>
            <div style="font-weight: 500;">Fitria Ramadhani Prihandiva</div>
            
            <div style="font-weight: 600; color: var(--text-muted);">NIM</div>
            <div style="font-weight: 500;">2241760055</div>
            
            <div style="font-weight: 600; color: var(--text-muted);">Kelas</div>
            <div style="font-weight: 500;">SIB 4D</div>
            
            <div style="font-weight: 600; color: var(--text-muted);">Alamat</div>
            <div style="font-weight: 500;">Jalan Bandulan Gang 8 Perum Metro Residence H7, Malang, Jawa Timur</div>
            
            <div style="font-weight: 600; color: var(--text-muted);">No. Telepon</div>
            <div style="font-weight: 500;">0895355779622</div>
            
            <div style="font-weight: 600; color: var(--text-muted);">Email</div>
            <div style="font-weight: 500;">prihandiva1711@gmail.com</div>
        </div>
    </div>
</div>
@endsection
