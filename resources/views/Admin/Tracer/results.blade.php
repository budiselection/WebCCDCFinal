<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Hasil Tracer Study</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 min-h-screen py-10">
<div class="max-w-6xl mx-auto bg-white p-8 rounded-2xl shadow">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold">Hasil Tracer Study</h1>
        <a href="{{ route('admin.tracer.export') }}" 
           class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700">
           Ekspor CSV
        </a>
    </div>

    @foreach ($sections as $section)
        <div class="mb-8">
            <h2 class="font-semibold text-lg mb-3 border-b pb-2">{{ $section->section_name }}</h2>

            @foreach ($section->questions as $q)
                <div class="mb-4">
                    <p class="font-medium mb-2">{{ $q->question_text }}</p>

                    <table class="w-full border text-sm mb-4">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="border p-2 text-left w-1/4">Nama Alumni</th>
                                <th class="border p-2 text-left">Jawaban</th>
                                <th class="border p-2 text-left w-1/5">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($q->answers as $a)
                                <tr>
                                    <td class="border p-2">{{ $a->user->name ?? '-' }}</td>
                                    <td class="border p-2">{{ $a->answer_text ?? '-' }}</td>
                                    <td class="border p-2">{{ $a->created_at->format('d-m-Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="border p-2 text-center text-gray-500">Belum ada jawaban</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            @endforeach
        </div>
    @endforeach
</div>
</body>
</html>
