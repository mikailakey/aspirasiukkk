@extends('layouts.app')

@section('content')

@if(session('success'))
<p style="color:green">{{ session ('success') }}</p>
@endif
<table border="2" cellspacing="2" cellpadding="10">
    <thead>
        <tr>
        <th>#</th>
            @if(auth()->user()->role == 'admin')
            <th>Nama Siswa</th>
            @endif
            <th>Tanggal</th>
            <th>Judul</th>
            <th>Kategori</th>
            @if(auth()->user()->role == 'admin')
            <th>Keterangan</th>
            @endif
            <th>Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($aspirasi as $a)
        <tr>
            <td>{{ $loop->iteration }}</td>
            @if(auth()->user()->role == 'admin')
            <td>
                {{$a->user->name ?? '-'}}
                [{{$a->user->nis ?? '-' }}]
            </td>
            @endif

            {{--Tanggal--}}
            <td>{{ $a->created_at->translatedFormat('d M Y') }}</td>

            <td>
                <a href="{{ route('aspirasi.show', $a->id)}}">
                    {{ $a->title }}
                </a>
            </td>
            
            {{--Kategori--}}
            <td>{{ $a->kategori->ket_kategori ?? '-' }}</td>

            @if(auth()->user()->role == 'admin')
            {{--Keterangan--}}
            <td>{{ $a->description }}</td>
            @endif

            <td>
                @if(auth()->user()->role == 'admin')
                <form method= "POST" action="{{ route('aspirasi.updateStatus', $a->id) }}">
                    @csrf
                    <select name="status" onchange="this.form.submit()">
                    <option value="menunggu" {{$a->status == 'menunggu'
                        ? 'selected' : ''}}>Menunggu</option>
                    <option value="diproses" {{$a->status == 'diproses'
                        ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{$a->status == 'selesai'
                        ? 'selected' : ''}}>Selesai</option>
                    </select>
                </form>
                @else
                {{ ucfirst($a->status) }}
                @endif
        </td>
                    </tr>
                    @empty
                    <tr>
                <td colspan="6" align="center"> Belum ada Pengaduan</td>
                    </tr>
        @endforelse
    </tbody>
</table>
@endsection