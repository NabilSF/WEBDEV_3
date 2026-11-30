@extends('layouts.app')

@section('title', 'Edit Inventaris')
@section('page_title', 'Edit Inventaris Alat')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('inventories.index') }}">Inventaris</a></li>
    <li class="breadcrumb-item active" aria-current="page">Edit</li>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">
            <div class="inv-card">
                <div class="inv-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <h2 class="h6 fw-bold mb-0 text-dark">
                        <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Inventaris: {{ $inventory->name }}
                    </h2>
                    <span class="inv-code-badge">{{ $inventory->code }}</span>
                </div>
                <div class="inv-card-body">
                    <form method="POST" action="{{ route('inventories.update', $inventory->id) }}">
                        @csrf
                        @method('PUT')
                        @include('inventories._form', ['submitLabel' => 'Perbarui Inventaris'])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
