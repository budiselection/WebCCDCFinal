@extends('layouts.app-sidebar')

@section('content')
<h3>Manajemen Tracer Study</h3>

@foreach($sections as $section)
<div class="card mt-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <strong>{{ $section->section_name }}</strong>
        <form action="{{ route('admin.tracer.section.delete', $section->section_id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger btn-sm">Hapus</button>
        </form>
    </div>
    <div class="card-body">
        <p>Kode: {{ $section->section_code }}</p>
        <p>Urutan: {{ $section->section_order }}</p>
        <p>Status: {{ $section->is_active ? 'Aktif' : 'Nonaktif' }}</p>

        <h5>Pertanyaan</h5>
        <ul>
            @foreach($section->questions as $question)
                <li>{{ $question->question_text }}</li>
            @endforeach
        </ul>

        <form action="{{ route('admin.tracer.question.store') }}" method="POST">
            @csrf
            <input type="hidden" name="section_id" value="{{ $section->section_id }}">
            <input type="text" name="question_text" placeholder="Tulis pertanyaan" class="form-control mb-2">
            <select name="question_type" class="form-control mb-2">
                <option value="text">Teks</option>
                <option value="radio">Pilihan Tunggal</option>
                <option value="checkbox">Pilihan Ganda</option>
            </select>
            <button class="btn btn-primary">Tambah Pertanyaan</button>
        </form>
    </div>
</div>
@endforeach

<form action="{{ route('admin.tracer.section.store') }}" method="POST" class="mt-4">
    @csrf
    <h4>Tambah Bagian Baru</h4>
    <input type="text" name="section_code" placeholder="Kode Bagian" class="form-control mb-2">
    <input type="text" name="section_name" placeholder="Nama Bagian" class="form-control mb-2">
    <input type="number" name="section_order" placeholder="Urutan" class="form-control mb-2">
    <select name="is_active" class="form-control mb-2">
        <option value="1">Aktif</option>
        <option value="0">Nonaktif</option>
    </select>
    <button class="btn btn-success">Tambah Bagian</button>
</form>
@endsection
