@extends('layouts.app')
@section('content')
@if(session('success'))
<p style="color:green">{{session('success')}}</p>
@endif 
<a href="{{route('admin.users.create')}}">Membuat Akun baru</a>
<table border="2" cellspacing="0" cellpadding="10">
    <thead>
        <tr>
            <th>#</th>  
            <th>NAMA</th>
            <th>USERNAME</th>
            <th>NIS</th>
            <th>ROLE</th>
            <th>AKSI</th>
        </tr>
    </thead>
</tbody>
@forelse ($user as $s)
<tr>
    <td>{{$loop->iteration}}</td>
    <td>{{$s->name}}</td>
    <td>{{$s->username}}</td>
    <td>{{$s->nis}}</td>
    <td>{{$s->role}}</td>

    <td>
        <a href="{{route ('admin.users.edit', $s->id)}}">Edit</a>
        <form action="{{route('admin.users.destroy', $s->id)}}" method="POST" style="display:inline;">
            @csrf 
            @method('DELETE')
            <button onclick="return confirm('Yakin mau Hapus Akun?')">Hapus</button>
</form>
    </td>
</tr>
@empty
<tr>
    <td colspan="6">Belum Ada Akun Siswa</td>
</tr>
@endforelse
</tbody>
</table>
<a href= "{{route('aspirasi.index')}}">Kembali</a>
@endsection