@extends('layouts.dashboard')

@section('title', 'Ajukan Surat Pengantar')

@section('content')
<div class="mb-3">
    <a href="{{ route('citizen.letters.index') }}" class="text-decoration-none small fw-semibold">← Kembali ke Pengajuan Surat Saya</a>
    <h2 class="h4 fw-bold mt-1 mb-0">Ajukan Format Surat Pengantar</h2>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Periksa kembali isian formulir:</strong>
        <ul class="mb-0 mt-1">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
    </div>
@endif

<div class="card border-0 shadow-sm">
    <div class="card-body p-4">
        <form method="POST" action="{{ route('citizen.letters.store') }}">
            @csrf
            @include('letters.partials.form-fields', ['prefillUser' => auth()->user()])
            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary px-4">Kirim Pengajuan Surat</button>
                <a href="{{ route('citizen.letters.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
