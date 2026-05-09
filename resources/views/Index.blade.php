<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Guru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
  </head>
  <body>
      <h2 class="text-center mb-5">
        Data Guru
      </h2>
 @if(session('success'))
   <div class="alert alert-success" id="success-alert">
     {{ session('success') }}
   </div>
   <script>
     setTimeout(function() {
       document.getElementById('success-alert').style.display = 'none';
     }, 2000);
   </script>
@endif
    <table class="table table-striped-columns">
  <thead>
    <tr>
      <th scope="col">No</th>
      <th scope="col">Kode Guru</th>
      <th scope="col">Nama</th>
      <th scope="col">Jenis Kelamin</th>
      <th scope="col">Mapel</th>
      <th scope="col">Status</th>
      <th scope="col">Nomor Telfon</th>
      <th scope="col">Aksi</th>
    </tr>
  </thead>
    @php
      $no = 1;
    @endphp
    @foreach ($data as $item)
  <tbody>
    <tr>
      <td>{{ $no++ }}</td>
      <td>{{ $item->kog }}</td>
      <td>{{ $item->nama }}</td>
      <td>{{ $item->jk }}</td>
      <td>{{ $item->mapel }}</td>
      <td>{{ $item->stats }}</td>
      <td>0{{ $item->nohp }}</td>
      <td>
        <a href="/editData/{{ $item->id }}" class="btn btn-warning">Edit</a>
        <a href="/guruDelete/{{ $item->id }}" class="btn btn-danger">Delete</a>
      </td>
    </tr> 
  </tbody>
 @endforeach
</table>

  <a href="{{ route('guru.create') }}" class="btn btn-primary">+ Tambah Data</a>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
  </body>
</html>