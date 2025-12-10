<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kelola Toko — Pengwebb</title>
</head>
<body>
@include('partials.header')
<div class="main">
    <div style="padding:24px;max-width:1100px;margin:0 auto">
        <div style="display:flex;align-items:center;justify-content:space-between;gap:12px">
            <div>
                <h2 style="margin:0">Kelola Toko</h2>
                <div class="muted">Kelola daftar toko (CRUD)</div>
            </div>
            <div>
                <a href="{{ route('stores.create') }}" class="btn-primary">+ Tambah Toko</a>
            </div>
        </div>

        <div class="card" style="margin-top:14px">
            <table>
                <thead>
                    <tr><th>Nama</th><th>Alamat</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse($stores as $s)
                    <tr>
                        <td>{{ $s->name }}</td>
                        <td>{{ $s->address }}</td>
                        <td>
                            <a href="{{ route('stores.edit', $s->id) }}" class="btn-ghost">Edit</a>
                            <form action="{{ route('stores.destroy', $s->id) }}" method="POST" style="display:inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn-ghost" style="color:#ff9b9b" onclick="return confirm('Yakin mau hapus?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="3" class="muted">Belum ada toko</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>