@extends('layouts.app')

@section('title', 'Créer un article')

@section('content')
    <div class="header">
        <h1>Créer un nouvel article</h1>
        <a href="{{ route('dashboard') }}">← Retour au dashboard</a>
    </div>

    <form action="{{ route('articles.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label for="title">Titre de l'article *</label>
            <input 
                type="text" 
                name="title" 
                id="title" 
                value="{{ old('title') }}"
                required
            >
            @error('title')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label for="content">Contenu de l'article *</label>
            <textarea 
                name="content" 
                id="content"
                required
            >{{ old('content') }}</textarea>
            @error('content')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit">📝 Publier l'article</button>
    </form>
@endsection