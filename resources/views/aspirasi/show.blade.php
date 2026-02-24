@extends('layouts.app')

@section('content')
@if(session('success'))
        <p style="color:green">{{session('success')}}</p>
    @endif
<article>
    <header>
<!--Menampilkan judul aspirasi-->
<h2>{{ $aspirasi->title }}</h2>
<p>
    Tanggal: {{$aspirasi->created_at->translatedFormat('d M Y')}}
</p>
<!--menampilkan status aspirasi-->
<p>Status: <strong>{{$aspirasi->status}}</strong></p>
    </header>

    <section>
<!--Menampilkan deskripsi aspirasi-->
<p>Deskripsi: {{$aspirasi->description}}</p>
</section>
@if($aspirasi->photo)
<p>Foto:</p>
<img  
    src="{{asset('storage/' . $aspirasi->photo) }}"
    alt="Foto pengaduan"
    style="max-width: 420px; height: auto; border: 1px solid #ccc; padding: 4px;">
    @endif

    <nav style="display: flex; align-items: center; gap: 26px;">
        <hr>
</nav>
<hr>
<section>
    <h3>balasan</h3>
    @if ($aspirasi->response->isEmpty())
    <p>Belum ada balasan</p>
    @else 
    <table>
        @foreach($aspirasi->response as $response)
        <tr>
            <td><strong>{{$response->user->name}}</strong></td>
            <td>:</td>
            <td>{{$response->message}}</td>
        </tr>
        @endforeach
    </table>
    @endif
</section>
    @if(auth()->user()->role == 'admin' || auth()->id() == $aspirasi->user_id)
    <section>
        <h3>Kirim Balasan</h3>
    <form method="POST" action="{{ route ('response.store', $aspirasi)}}">
        @csrf
        <table>
            <tr>
                <td><label for="message">Pesan:</label></td>
            </tr>
            <tr>
                <td><textarea id="message" name="message" required></textarea></td>
</tr>
<tr>
<td colspan="2" align="right">
    <button type="submit">Kirim Balasan</button>
</td>
</tr>
</table>
</form>
</section>
@endif
</article>
@endsection