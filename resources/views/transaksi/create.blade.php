<!DOCTYPE html>
<html>
<head>
<title>Tambah Transaksi</title>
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
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Card */
.card {
    background: white;
    padding: 25px;
    border-radius: 12px;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
}

/* Title */
h2 {
    text-align: center;
    margin-bottom: 20px;
}

/* Label */
label {
    font-size: 14px;
    color: #555;
}

/* Input */
input, select {
    width: 100%;
    padding: 10px;
    margin: 6px 0 12px;
    border: 1px solid #ddd;
    border-radius: 6px;
    transition: 0.3s;
}

input:focus, select:focus {
    border-color: #667eea;
    outline: none;
}

/* Button */
button {
    width: 100%;
    padding: 12px;
    background: #2ecc71;
    color: white;
    border: none;
    border-radius: 8px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #27ae60;
}

/* Error */
.error {
    color: red;
    font-size: 13px;
    margin-bottom: 10px;
}

/* Back link */
.back {
    display: block;
    text-align: center;
    margin-top: 10px;
    text-decoration: none;
    color: #555;
}
</style>
</head>
<body>

<div class="card">

<h2>➕ Tambah Transaksi</h2>

{{-- VALIDASI ERROR --}}
@if ($errors->any())
<div class="error">
    @foreach ($errors->all() as $error)
        <div>{{ $error }}</div>
    @endforeach
</div>
@endif

<form action="/transaksi" method="POST">
@csrf

<label>Tanggal</label>
<input type="date" name="tanggal" required>

<label>Keterangan</label>
<input type="text" name="keterangan" placeholder="Contoh: Beli makan, gaji, dll" required>

<label>Jumlah</label>
<input type="number" name="jumlah" placeholder="Contoh: 50000" required>

<label>Jenis Transaksi</label>
<select name="jenis" required>
    <option value="">-- Pilih Jenis --</option>
    <option value="masuk">Pemasukan</option>
    <option value="keluar">Pengeluaran</option>
</select>

<button type="submit">Simpan</button>

</form>

<a href="/transaksi" class="back">← Kembali</a>

</div>

</body>
</html>