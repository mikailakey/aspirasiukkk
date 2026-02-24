@extends('layouts.app')

@section('content')
<form action="{{route('aspirasi.store')}}" method="POST" enctype="multipart/form-data"> 
@csrf
<table cellpadding="5">
    <tr>
        <td>Judul</td>
        <td><input type="text" name="title" required></td>
</tr>
<tr>
    <td>Deskripsi</td>
    <td><textarea name="description" required></textarea></td>
</tr>
<tr>
    <td>Kategori</td>
    <td>
    <select name="id_kategori" required>
        <option value="">--Pilih Kategori--</option>
        @foreach ($kategori as $k)
        <option value= "{{ $k->id }}">{{$k->ket_kategori}}</option>
        @endforeach 
</select>
</td>   
</tr> 


<tr>   
<td>Foto</td>
<td><input type="file" name="photo"></td>
</tr>

<tr>
    <td><button type="submit">Kirim</button></td>
</tr>
</table>
</form>
@endsection