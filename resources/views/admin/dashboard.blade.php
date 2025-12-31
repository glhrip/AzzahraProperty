@extends('admin.app')

@section('title', 'Dashboard')

@section('content')
    <div class="card">
        <h3>Selamat Datang Admin 👋</h3>
        <p>
            Anda login sebagai <strong>{{ auth()->user()->name }}</strong>.
            Gunakan menu di samping untuk mengelola property.
        </p>
    </div>
@endsection
