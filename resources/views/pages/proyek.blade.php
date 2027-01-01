@extends('layouts.app')

@section('title', 'Portofolio Proyek — Willy Rahma Wijaya')

@section('content')
  <div class="pt-12">
    @include('sections.proyek', ['isFullPage' => true])
  </div>
@endsection
