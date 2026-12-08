@extends('layouts.app')

@section('content')
    <div class="container text-center my-5">
        <h1 class="mb-4">Belajar Routing &amp; Blade Layout pada Laravel 13</h1>
        <div class="p-5 bg-light rounded-3 border">
            <i class="bi-hexagon-fill fs-1 text-primary"></i>
            <h3 class="mt-3">Welcome to Data Master</h3>
            <p class="text-muted mb-4">Halaman Welcome yang terhubung lewat <code>layouts/nav.blade.php</code> (Soal 10.6 no. 3).</p>
            <div class="d-grid gap-2 col-md-4 mx-auto">
                <a class="btn btn-dark" href="{{ route('home') }}">Home</a>
                <a class="btn btn-primary" href="{{ route('employees.index') }}">Employee List</a>
            </div>
        </div>
    </div>
@endsection
