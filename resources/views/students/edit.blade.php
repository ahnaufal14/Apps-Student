
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Mahasiswa</title>
</head>
<body>
    <h2>Edit Data Mahasiswa</h2>

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>NIM</label><br>
        <input type="text" name="nim" value="{{ $student->nim }}" required><br><br>

        <label>Nama</label><br>
        <input type="text" name="nama" value="{{ $student->nama }}" required><br><br>

        <label>Email</label><br>
        <input type="email" name="email" value="{{ $student->email }}" required><br><br>

        <label>Jurusan</label><br>
        <input type="text" name="jurusan" value="{{ $student->jurusan }}" required><br><br>

        <label>Alamat</label><br>
        <textarea name="alamat">{{ $student->alamat }}</textarea><br><br>

        <button type="submit">Update</button>
    </form>

    <br>
    <a href="{{ route('students.index') }}">Kembali</a>
</body>
</html>
