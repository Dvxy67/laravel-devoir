<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;

class ArticleController extends Controller
{
    // Afficher le formulaire de création
    public function create()
    {
        if (!session('user_id')) {
            return redirect()->route('home')
                ->with('error', 'Connectez-vous pour créer un article');
        }

        return view('articles.create');
    }

    // Enregistrer l'article
    public function store(Request $request)
    {
        if (!session('user_id')) {
            return redirect()->route('home');
        }

        // Validation
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string|min:10'
        ]);

        // Création de l'article
        Article::create([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'user_id' => session('user_id')
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Article créé avec succès !');
    }
}
