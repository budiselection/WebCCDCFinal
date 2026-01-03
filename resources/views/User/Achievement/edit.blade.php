@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-6">
    <h2 class="text-2xl font-bold mb-4">Edit Project</h2>
    <form action="{{ route('user.achievements.update', $achievement->id) }}" method="POST">
        @csrf 
        @method('PUT')

        <div class="mb-4">
            <label class="block">Judul Project</label>
            <input type="text" name="title" value="{{ $achievement->title }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block">Deskripsi</label>
            <textarea name="description" class="w-full border rounded p-2">{{ $achievement->description }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block">Semester</label>
            <input type="text" name="semester" value="{{ $achievement->semester }}" class="w-full border rounded p-2" required>
        </div>

        <div class="mb-4">
            <label class="block">Link Bukti</label>
            <input type="url" name="link" value="{{ $achievement->link }}" class="w-full border rounded p-2">
        </div>

        <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded">Update</button>
    </form>
</div>

@endsection
