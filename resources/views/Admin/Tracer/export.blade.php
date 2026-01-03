@extends('layouts.app-sidebar')

@section('content')
<h3>Data Jawaban Tracer Study</h3>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>Bagian</th>
            <th>Pertanyaan</th>
            <th>Jawaban</th>
        </tr>
    </thead>
    <tbody>
        @foreach($answers as $answer)
        <tr>
            <td>{{ $answer->user->name ?? '-' }}</td>
            <td>{{ $answer->question->section->section_name ?? '-' }}</td>
            <td>{{ $answer->question->question_text ?? '-' }}</td>
            <td>{{ $answer->answer_text }}</td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
