@extends('layouts.raw')

{{-- Pasar el título de la página al layout --}}
@section('title', $page->title)

@section('content')
    {{-- Renderizar directamente el contenido HTML --}}
    {!! $page->content !!}
@endsection
