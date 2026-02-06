@extends('layouts.app')

@section('title', 'Accueil')

@section('content')
    <div class="header">
        <h1>Bienvenue sur Laravel Auth</h1>
    </div>

    @if(session('user_id'))
        <!-- Si connecté -->
        <p>Connecté en tant que : <strong>{{ session('username') }}</strong></p>
        
        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit">Se déconnecter</button>
        </form>

        <p style="margin-top: 20px;">
            <a href="{{ route('dashboard') }}">Aller au dashboard →</a>
        </p>
    @else
        <!-- Si non connecté : formulaire de login -->
        <h2>Connexion</h2>
        
        <form action="{{ route('login') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="username">Nom d'utilisateur</label>
                <input 
                    type="text" 
                    name="username" 
                    id="username" 
                    value="{{ old('username') }}"
                    required
                >
                @error('username')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input 
                    type="password" 
                    name="password" 
                    id="password"
                    required
                >
                @error('password')
                    <span class="error">{{ $message }}</span>
                @enderror
            </div>

            @error('login')
                <div class="error" style="margin-bottom: 15px;">{{ $message }}</div>
            @enderror

            <button type="submit">Se connecter</button>
        </form>
    @endif
@endsection