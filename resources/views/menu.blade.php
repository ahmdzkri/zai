@extends('layout')

@section('content')
<h3>Daftar Menu Catering</h3>

@foreach($menus as $menu)
    <div class="menu">
        <strong>{{ $menu->nama_menu }}</strong><br>
        Jenis: {{ $menu->jenis_menu }}<br>
        Harga: Rp {{ number_format($menu->harga) }}
    </div>
@endforeach
@endsection
