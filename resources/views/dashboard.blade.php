@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="header">
        <h1>Tableau de bord</h1>
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit">Déconnexion</button>
        </form>
    </div>

    <p>Bienvenue <strong>{{ $user->username }}</strong> !</p>
    
    <p>Membre depuis le {{ $user->created_at->format('d/m/Y') }}</p>

    <h2 style="margin-top: 30px;">Actions</h2>
    
    <p>
        <a href="{{ route('articles.create') }}">
            <button type="button">✍️ Créer un article</button>
        </a>
    </p>

    <h2 style="margin-top: 30px;">Mes articles</h2>
    
    @if($user->articles->count() > 0)
        @foreach($user->articles as $article)
            <div style="border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; border-radius: 4px;">
                <h3>{{ $article->title }}</h3>
                <p>{{ Str::limit($article->content, 100) }}</p>
                <small style="color: #666;">Créé le {{ $article->created_at->format('d/m/Y à H:i') }}</small>
            </div>
        @endforeach
    @else
        <p style="color: #666;">Vous n'avez pas encore créé d'article.</p>
    @endif
@endsection