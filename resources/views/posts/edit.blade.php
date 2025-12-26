@extends('layout')

@section('title','Editar Posts')

@section('content')
    <h1>Editar Posts</h1>
    <form action="{{ route('posts.update' , $post) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="titulo">Título:</label>
        <input type="text" name="titulo" id="titulo" value="{{ $post->titulo }}" required>
        <label for="contenido">Contenido:</label>
        <textarea name="contenido" id="contenido" required>{{ $post->contenido }}</textarea>
        <button type="submit">Actualizar</button>
    </form>
@endsection