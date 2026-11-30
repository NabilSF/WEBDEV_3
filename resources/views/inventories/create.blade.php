@extends('layouts.app')

@section('title', 'Tambah Inventaris')
@section('page_title', 'Tambah Inventaris Alat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('inventories.index') }}">Inventaris</a></li>
    <li class="breadcrumb-item active" aria-current="page">Tambah</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="inv-card">
                <div class="inv-card-header">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-plus-circle me-2 text-primary"></i>Formulir Inventaris Baru
                    </h2>
                </div>
                <div class="inv-card-body">
                    <form method="POST" action="{{ route('inventories.store') }}">
                        @csrf
                        @include('inventories._form', ['submitLabel' => 'Simpan Inventaris'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
