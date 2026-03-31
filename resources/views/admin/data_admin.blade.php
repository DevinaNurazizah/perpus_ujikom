<!DOCTYPE html>
<html>
<head>
    <title>Data Admin</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #fdfaf6;
            margin: 0;
            padding: 40px;
        }

        h1 {
            color: #3e2723;
            margin: 0;
        }

        .container {
            width: 90%;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 1px solid #efebe9;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background-color: #5d4037;
            color: white;
        }

        th, td {
            padding: 12px;
            text-align: center;
            border-bottom: 1px solid #efebe9;
        }

        tr:nth-child(even) {
            background-color: #fdfaf6;
        }

        tr:hover {
            background-color: #efebe9;
        }

        .empty {
            text-align: center;
            padding: 20px;
            color: #6d4c41;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-admin {
            background-color: #c62828;
            color: white;
        }

        .btn-tambah {
            background-color: #8d6e63;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.3s;
        }

        .btn-tambah:hover {
            background-color: #5d4037;
        }

        .btn-edit {
            background-color: #8d6e63;
            color: white;
            padding: 6px 12px;
            text-decoration: none;
            border-radius: 4px;
            font-size: 12px;
            margin-right: 5px;
            transition: 0.3s;
        }

        .btn-edit:hover {
            background-color: #5d4037;
        }

        .btn-hapus {
            background-color: #c62828;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            transition: 0.3s;
        }

        .btn-hapus:hover {
            background-color: #b71c1c;
        }

    </style>
</head>
<body>

<div class="container">
    
    <div class="top-bar">
        <h1>Data Admin</h1>
        <a href="/tambah_admin/create" class="btn-tambah">
            + Tambah Admin
        </a>
    </div>

    @if(session('success'))
        <div style="background-color: #efebe9; color: #5d4037; padding: 10px; border-radius: 5px; margin-bottom: 20px; border-left: 5px solid #8d6e63;">
            {{ session('success') }}
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($admins as $admin)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $admin->name }}</td>
                <td>{{ $admin->email }}</td>
                <td>
                    <span class="badge badge-admin">Admin</span>
                </td>
                <td>
                    @if($admin->id != auth()->id())
                    <a href="/data_admin/{{ $admin->id }}/edit" class="btn-edit">Edit</a>
                    <form action="/data_admin/{{ $admin->id }}" method="POST" style="display:inline;" onsubmit="return confirm('Yakin ingin menghapus admin ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-hapus">Hapus</button>
                    </form>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="empty">Belum ada data admin</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</div>

</body>
</html>
