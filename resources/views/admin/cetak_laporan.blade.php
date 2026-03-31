<!DOCTYPE html>
<html>
<head>
    <title>Cetak Laporan Perpustakaan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            text-transform: uppercase;
        }
        .section {
            margin-bottom: 40px;
        }
        .section h2 {
            background-color: #eee;
            padding: 5px 10px;
            border-left: 5px solid #000;
            font-size: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
        }
        @media print {
            .no-print {
                display: none;
            }
        }
        .btn-print {
            background-color: #2e7d32;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            margin-bottom: 20px;
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print">
        <a href="/laporan" class="btn-print">Kembali ke Laporan</a>
        <button onclick="window.print()" class="btn-print">Cetak Laporan</button>
    </div>

    <div class="header">
        <h1>Laporan Perpustakaan Digital</h1>
        <p>Jl. Pendidikan No. 123, Kota Anda | Telp: (021) 12345678</p>
        <p>
            Laporan: 
            @if($type == 'buku') Data Koleksi Buku 
            @elseif($type == 'peminjaman') Data Transaksi Peminjaman 
            @elseif($type == 'pengembalian') Data Transaksi Pengembalian 
            @else Keseluruhan 
            @endif
        </p>
        <p>Tanggal Cetak: {{ date('d-m-Y H:i') }}</p>
    </div>

    <!-- DATA BUKU -->
    @if($type == 'all' || $type == 'buku')
    <div class="section">
        <h2>1. Data Koleksi Buku</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
                    <th>Judul Buku</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dataBuku as $buku)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $buku->judul }}</td>
                    <td>{{ $buku->penulis }}</td>
                    <td>{{ $buku->penerbit }}</td>
                    <td>{{ $buku->tahun }}</td>
                    <td>{{ $buku->stok }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- DATA PEMINJAMAN -->
    @if($type == 'all' || $type == 'peminjaman')
    <div class="section">
        <h2>{{ $type == 'all' ? '2.' : '1.' }} Data Transaksi Peminjaman</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataPeminjaman as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->user->name ?? 'User dihapus' }}</td>
                    <td>{{ $p->buku->judul ?? 'Buku dihapus' }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}</td>
                    <td>{{ ucfirst($p->status) }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center;">Belum ada data peminjaman aktif</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif

    <!-- DATA PENGEMBALIAN -->
    @if($type == 'all' || $type == 'pengembalian')
    <div class="section">
        <h2>{{ $type == 'all' ? '3.' : '1.' }} Data Transaksi Pengembalian</h2>
        <table>
            <thead>
                <tr>
                    <th style="width: 30px;">No</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dataPengembalian as $p)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $p->user->name ?? 'User dihapus' }}</td>
                    <td>{{ $p->buku->judul ?? 'Buku dihapus' }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('d-m-Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_kembali)->format('d-m-Y') }}</td>
                    <td>Dikembalikan</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Belum ada data pengembalian</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif

    <div class="footer">
        <p>Dicetak pada: {{ date('d F Y') }}</p>
        <br><br><br>
        <p>( .................................... )</p>
        <p>Petugas Perpustakaan</p>
    </div>

</body>
</html>
