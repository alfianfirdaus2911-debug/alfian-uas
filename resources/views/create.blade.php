<!DOCTYPE html>
<html>

<head>

<title>Tambah Kue</title>

<style>

body{

font-family:Arial;
background:#f5f5f5;

}


.form{

width:500px;
margin:auto;
margin-top:50px;
background:white;
padding:30px;

border-radius:10px;

}


input,textarea{

width:100%;
padding:10px;
margin-top:5px;
margin-bottom:15px;

}



button{

padding:10px 20px;
background:#27ae60;
border:none;
color:white;
cursor:pointer;

}


</style>


</head>

<body>



<div class="form">

<h2>Tambah Kue</h2>


<form action="{{route('kue.store')}}"
method="POST">

@csrf



Nama Kue

<input type="text"
name="nama_kue">



Harga

<input type="number"
name="harga">



Stok

<input type="number"
name="stok">



Deskripsi

<textarea name="deskripsi"></textarea>



<button>

Simpan

</button>


</form>


</div>

</body>

</html>