@extends('layouts.app')

@section('content')
<h3>Mengedit Akun Siswa<h3>

<form method="POST" action="{{route('admin.users.update', $user->id)}}">
    @csrf 
    @method('PUT')

    <input type="text" name="name" value="{{$user->name}}" required><br><br>
    <input type="text" name="username" value="{{$user->username}}" required><br><br>
    <input type="text" name="nis" value="{{$user->nis}}" required><br><br>
    <input type="password" name="password" placeholder="Password baru"><br><br>
    <input type="password" name="password_confirmation" placeholder="Ulangi password"><br><br>

    <button type="submit">Update</button>
</form>
@endsection