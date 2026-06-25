<!DOCTYPE html>
<html>
<head>
    <title>Data Kue</title>

<style>

body{
    font-family:Arial;
    background:#f4f6f9;
    margin:30px;
}

.container{
    width:90%;
    margin:auto;
}

.btn{
    padding:10px 15px;
    text-decoration:none;
    border-radius:5px;
    color:white;
}

.tambah{
    background:green;
}

.edit{
    background:orange;
}

.hapus{
    background:red;
}

table{
    width:100%;
    border-collapse:collapse;
    margin-top:20px;
}

th,td{
    border:1px solid #ddd;
    padding:10px;
}

th{
    background:#3498db;
    color:white;
}

.success{
    background:#2ecc71;
    padding:10px;
    color:white;
    margin-top:10px;
}

</style>

</head>
<body>


<div class="container">

<h2>Data Kue</h2>

<a href="{{ route('pdf') }}">
    Cetak PDF
</a>

<a href="{{ route('kue.create') }}"
class="btn tambah">
Tambah Kue
</a>


@if(session('success'))

<div class="success">
{{session('success')}}
</div>

@endif



<table>

<tr>

<th>No</th>
<th>Nama</th>
<th>Harga</th>
<th>Stok</th>
<th>Aksi</th>

</tr>


@foreach($kues as $kue)

<tr>

<td>{{$loop->iteration}}</td>

<td>{{ $kue->nama_kue }}</td>

<td>Rp {{$kue->harga}}</td>

<td>{{$kue->stok}}</td>


<td>

<a href="{{route('kue.edit',$kue->id)}}"
class="btn edit">
Edit
</a>



<form action="{{route('kue.destroy',$kue->id)}}"
method="POST"
style="display:inline;">


@csrf
@method('DELETE')


<button class="btn hapus">
Hapus
</button>

</form>

</td>

</tr>

@endforeach


</table>

</div>

</body>
</html>