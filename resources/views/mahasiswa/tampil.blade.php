<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
</head>
<body>
    <h2>Data dari Session</h2>

    @if ($mahasiswa)
        <p>Nama: {{ $mahasiswa['nama'] }}</p>
        <p>NIM: {{ $mahasiswa['nim'] }}</p>
    @else
        <p>Belum ada data.</p>
    @endif

    <a href="{{ route('mahasiswa.form') }}">Kembali ke form</a>
</body>
</html>