<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Input Mahasiswa</title>
</head>
<body>
    <h2>Form Data Mahasiswa</h2>

    @foreach ($errors->all() as $error)
        <p style="color:red">{{ $error }}</p>
    @endforeach

    <form action="{{ route('mahasiswa.simpan') }}" method="POST">
        @csrf
        <p>Nama: <input type="text" name="nama" value="{{ old('nama') }}"></p>
        <p>NIM: <input type="text" name="nim" value="{{ old('nim') }}"></p>
        <button type="submit">Simpan</button>
    </form>
</body>
</html>