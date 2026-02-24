<!DOCTYPE html>
<html>
<head>
    <title>Pengaduan Aspirasi Sarana Sekolah</title>
</head>
<body>
    <h1>Pengaduan Aspirasi Sarana Sekolah</h1>
    <hr>
    <nav style="display: flex; align-items: center; gap: 10px;">
        <a href="{{route('aspirasi.index')}}">Home</a> |
        @if(auth()->user()->role == 'admin')
        <a href="{{route ('admin.users.index')}}">Tambah akun Siswa</a>
        @endif
        @if(auth()->user()->role == 'user')
        <a href= "{{route('aspirasi.create')}}">Buat Pengaduan Baru</a> |
        @endif 
        <p style="margin: 0;">Hai, {{auth()->user()->name}}</p>
        <form method="POST" action="{{route ('logout')}}">
            @csrf 
            <button type="submit">LOGOUT</button>
</form>
</nav>
<hr>
@yield('content')
</body>
</html>