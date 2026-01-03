
@extends('layouts.app')

@section('title', 'Landing Page - CCDC')
      @php
      session(['last_list' => request()->fullUrl()]);
  @endphp
@section('content')
@include('landing')
@endsection