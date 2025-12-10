<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kelola Stok — Pengwebb</title>
</head>
<body>
@include('partials.header')
<div class="main">
    <div style="padding:24px;max-width:1100px;margin:0 auto">
        <div style="display:flex;align-items:center;justify-content:space-between">
            <div>
                <h2 style="margin:0">Riwayat Perubahan Stok</h2>
                <div class="muted">Lihat dan catat perubahan stok produk</div>
            </div>
            <div>
                <a href="{{ route('stocks.create') }}" class="btn-primary">+ Tambah Perubahan Stok</a>
            </div>
        </div>

        <div class="card" style="margin-top:14px">
            <table>
                <thead>
                    <tr><th>Produk</th><th>Tipe</th><th>Jumlah</th><th>Catatan</th><th>Tanggal</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($movements as $m)
                    <tr>
                        <td>{{ $m->product?->name }}</td>
                        <td>{{ $m->movement_type }}</td>
                        <td>{{ $m->quantity }}</td>
                        <td>{{ $m->note }}</td>
                        <td>{{ $m->created_at }}</td>
                        <td>
                            <form action="{{ route('stocks.destroy', $m->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn-ghost" style="color:#ff9b9b" onclick="return confirm('Hapus catatan stok?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="muted">Belum ada catatan stok</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>