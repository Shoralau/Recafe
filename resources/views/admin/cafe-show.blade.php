@extends('layouts.admin')

@section('title', 'Detail Cafe - Recafe')

@section('admin-content')
    <div class="mx-auto max-w-3xl">
        <h1 class="text-2xl font-bold text-foreground sm:text-[34px]">{{ $cafe->nama_cafe }}</h1>
        <dl class="mt-8 grid gap-px overflow-hidden rounded-2xl border border-border bg-border">
            <div class="grid gap-1 bg-surface px-5 py-4 sm:grid-cols-[180px_1fr]">
                <dt class="text-sm text-muted">ID cafe</dt>
                <dd class="text-sm font-semibold text-foreground">{{ $cafe->id_cafe }}</dd>
            </div>
            <div class="grid gap-1 bg-surface px-5 py-4 sm:grid-cols-[180px_1fr]">
                <dt class="text-sm text-muted">Alamat</dt>
                <dd class="text-sm text-foreground">{{ $cafe->alamat_cafe }}</dd>
            </div>
        </dl>
    </div>
@endsection
