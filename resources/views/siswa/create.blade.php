<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Tambah Siswa</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
  <h3>Form Tambah Siswa</h3>

  <form action="{{ route('siswa.store') }}" method="POST">
    @csrf

  
    <div class="mb-2">
      <label class="form-label">Kelas</label>
      <select name="kelas_id" class="form-control">
        @foreach($kelas as $k)
          <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option>
        @endforeach
      </select>
    </div>

   
    <div class="mb-2">
      <label class="form-label">NIS</label>
      <input type="text" class="form-control" name="nis">
    </div>

    <div class="mb-2">
      <label class="form-label">Nama Siswa</label>
      <input type="text" class="form-control" name="nama_siwa">
    </div>

    <div class="mb-2">
      <label class="form-label">Jenis Kelamin</label>
      <select name="jenis_kelamin" class="form-control">
        <option value="L">Laki-laki</option>
        <option value="P">Perempuan</option>
      </select>
    </div>

    
    <div class="mb-2">
      <label class="form-label">Tanggal Lahir</label>
      <input type="date" class="form-control" name="tanggal_lahir">
    </div>

 
    <div class="mb-2">
      <label class="form-label">Alamat</label>
      <textarea class="form-control" name="alamat"></textarea>
    </div>


    <div class="mb-2">
      <label class="form-label">Email</label>
      <input type="email" class="form-control" name="email">
    </div>

   
    <div class="mb-3">
      <label class="form-label">No Telepon</label>
      <input type="text" class="form-control" name="no_telepon">
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
