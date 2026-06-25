<!DOCTYPE html>
<html>

<head>

<title>Edit Kue</title>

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
background:orange;

border:none;

color:white;

cursor:pointer;

}

</style>

</head>

<body>



<div class="form">

<h2>Edit Kue</h2>



<form action="{{route('kue.update',$kue->id)}}"
method="POST">


@csrf
@method('PUT')



Nama Kue

<input type="text"
name="nama_kue"
value="{{$kue->nama_kue}}">



Harga

<input type="number"
name="harga"
value="{{$kue->harga}}">



Stok

<input type="number"
name="stok"
value="{{$kue->stok}}">



Deskripsi

<textarea name="deskripsi">{{$kue->deskripsi}}</textarea>



<button>

Update

</button>



</form>


</div>


</body>

</html>