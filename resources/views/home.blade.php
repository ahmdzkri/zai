@extends('layout')

@section('content')
<h3>Selamat Datang di Catering Berkah</h3>
<p>Kami menyediakan layanan catering paket dan satuan untuk berbagai acara.</p>

<h4>Menu Paket</h4>
@foreach($menusPaket as $menu)
    <div class="menu">
        <strong>{{ $menu->nama_menu }}</strong><br>
        Harga: Rp {{ number_format($menu->harga) }}
    </div>
@endforeach

<h4>Menu Satuan</h4>
@foreach($menusSatuan as $menu)
    <div class="menu">
        <strong>{{ $menu->nama_menu }}</strong><br>
        Harga: Rp {{ number_format($menu->harga) }}
    </div>
@endforeach
@endsection
