@extends('layouts.admin') {{-- Ini memanggil file admin.blade.php kamu --}}

@section('title', 'Daftar Material') {{-- Ini mengisi @yield('title') di induk --}}

@section('content')
    {{-- Copy-paste kode tabel Bootstrap yang tadi di sini --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold">Master Bahan Baku</h2>
       <a href="{{ route('material.pokok.create') }}" class="btn btn-primary">+ Tambah Material</a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    {{-- Judul tabel sesuai data dummy excel kamu --}}
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Bahan Baku</th>
                            <th>Satuan</th>
                              <th>Tebal (cm)</th>
                            <th>Panjang (m)</th>
                            <th>Lebar (cm)</th> 
                            <th>Stok Minimum</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    <tbody>
    @foreach($materials as $item)
    <tr>
        <td>{{ $loop->iteration }}</td>
        <td>{{ $item->nama_material }}</td>
        <td>{{ $item->satuan }}</td>
        <td>{{ $item->tebal ?? '-' }}</td> 
        <td>{{ $item->panjang ?? '-' }}</td>
        <td>{{ $item->lebar ?? '-' }}</td>
        <td>{{ $item->stok_minimum }}</td>
        <td>
            </td>
    </tr>
    @endforeach
</tbody>
                </table>
            </div>
        </div>
    </div>
@endsection