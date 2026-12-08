@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h4>{{ $pageTitle }}</h4>
        <hr>
        <div class="p-4 bg-light rounded-3 border">
            <div class="d-flex align-items-center mb-3">
                <div class="bi-person-circle me-3 fs-1"></div>
                <div>
                    <h4 class="mb-0">{{ Auth::user()->name }}</h4>
                    <small class="text-muted">Pengguna yang sedang login</small>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-6 mb-2">
                    <label class="form-label text-muted mb-1">Nama</label>
                    <h5>{{ Auth::user()->name }}</h5>
                </div>
                <div class="col-md-6 mb-2">
                    <label class="form-label text-muted mb-1">Email</label>
                    <h5>{{ Auth::user()->email }}</h5>
                </div>
            </div>
        </div>
    </div>
@endsection
