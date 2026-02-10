<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  </head>
  <body>
   <div class="container">
    <h3>Data Siswa</h3>
    <a href="{{ route('siswa.create') }}" class="btn btn-primary mb-3">Tambah Siswa</a>
    <table class="table">
  <thead>
    <tr>
      <th scope="col">#</th>
      <th scope="col">NIS</th>
      <th scope="col">Nama</th>
      <th scope="col">JK</th>
      <th scope="col">Tgl Lahir</th>
      <th scope="col">Kelas</th>
      <th scope="col">Email</th>
      <th scope="col">No HP</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
  <tbody>
    @foreach($data as $index => $siswa)
    <tr>
      <th scope="row">{{ $index + 1 }}</th>
      <td>{{ $siswa->nis }}</td>
      <td>{{ $siswa->nama_siwa }}</td>
      <td>{{ $siswa->jenis_kelamin }}</td>
      <td>{{ $siswa->tanggal_lahir }}</td>
      <td>{{ $siswa->kelas->nama_kelas ?? '-' }}</td>
      <td>{{ $siswa->email }}</td>
      <td>{{ $siswa->no_telepon }}</td>
     <td>
       <a href="{{ route('siswa.edit', $siswa->id) }}" class="btn btn-warning btn-sm">Ubah</a>
       <form action="{{ route('siswa.destroy', $siswa->id) }}" method="POST" style="display:inline">
         @csrf
         @method('DELETE')
         <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus?')">Hapus</button>
       </form>
    </td>
    </tr>
    @endforeach
  </tbody>
</table>
   </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
  </body>
</html>