<!DOCTYPE html>
<html>
<head>
<title>Keuangan Harian</title>
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    min-height: 100vh;
    padding: 30px;
}

/* Container */
.container {
    max-width: 700px;
    margin: auto;
}

/* Title */
h1 {
    color: white;
    margin-bottom: 20px;
    text-align: center;
}

/* Card */
.card {
    background: white;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.1);
}

/* Saldo */
.saldo {
    font-size: 22px;
    font-weight: bold;
    text-align: center;
    color: #2ecc71;
}

/* Button */
.btn {
    display: inline-block;
    background: #3498db;
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    text-decoration: none;
    margin-bottom: 15px;
    transition: 0.3s;
}

.btn:hover {
    background: #2980b9;
}

/* List item */
.item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 12px 0;
    border-bottom: 1px solid #eee;
}

/* Left text */
.item-info {
    font-size: 14px;
    color: #555;
}

/* Amount */
.masuk {
    color: #27ae60;
    font-weight: bold;
}

.keluar {
    color: #e74c3c;
    font-weight: bold;
}

/* Empty state */
.empty {
    text-align: center;
    color: #888;
    padding: 15px;
}
</style>
</head>
<body>

<div class="container">

<h1>💰 Catatan Keuangan</h1>

<div class="card saldo">
Saldo: Rp {{ number_format($saldo ?? 0, 0, ',', '.') }}
</div>

<a href="/transaksi/create" class="btn">+ Tambah Transaksi</a>

<div class="card">

@forelse($data as $t)
<div class="item">

<div class="item-info">
{{ \Carbon\Carbon::parse($t->tanggal)->format('d M Y') }} <br>
<strong>{{ $t->keterangan }}</strong>
</div>

@if($t->jenis == 'masuk')
<div class="masuk">
+ Rp{{ number_format($t->jumlah, 0, ',', '.') }}
</div>
@else
<div class="keluar">
- Rp{{ number_format($t->jumlah, 0, ',', '.') }}
</div>
@endif

</div>
@empty
<div class="empty">Belum ada transaksi</div>
@endforelse

</div>

</div>

</body>
</html>