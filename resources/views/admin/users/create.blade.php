@extends('layouts.app')

@section('content')
<h3>BUAT AKUN SISWA</h3>

@if(session('success'))
<p style="color:green">{{session ('success')}}</p>
@endif

@if($errors->any())
<ul style="color:red">
    @foreach ($errors->all () as $error)
    <li>{{$error}}</li>
    @endforeach
</ul>
@endif 

<form method="POST" action="{{route('admin.users.store')}}">
    @csrf 
    <input type="text" name="name" placeholder="Nama" required><br><br>
    <input type="text" name="username" placeholder="Username" required><br><br>
    <input type="text" name="nis" placeholder="NIS" required><br><br>
    <input type="text" name="kelas" placeholder="Kelas" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <input type="password" name="password_confirmation" placeholder="Ulangi Password" required><br><br>
    <button type="submit">Buat Akun</button>
</form>
@endsection 