@extends('layouts.app')

@section('title', 'Tambah Lokasi')
@section('page_title', 'Tambah Lokasi Penyimpanan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('locations.index') }}">Lokasi</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-8">
            <div class="inv-card">
                <div class="inv-card-header">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-plus-circle me-2 text-primary"></i>Formulir Lokasi Baru
                    </h2>
                </div>
                <div class="inv-card-body">
                    <form method="POST" action="{{ route('locations.store') }}">
                        @csrf
                        @include('locations._form', ['submitLabel' => 'Simpan Lokasi'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
