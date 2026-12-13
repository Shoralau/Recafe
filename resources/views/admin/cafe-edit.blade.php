@extends('layouts.admin')

@section('title', 'Edit Cafe - Recafe')

@section('admin-content')
    <div class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-bold text-foreground sm:text-[34px]">Edit cafe</h1>
        <p class="mt-3 text-sm text-muted">Form pengubahan data {{ $cafe->nama_cafe }} belum tersedia.</p>
    </div>
@endsection
