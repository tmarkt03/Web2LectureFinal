<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::all();     // JSON format. Try: print_r($articles);
        return view("index", compact('articles'));
    }

    public function create()
    {
        return view('create-article');
    }

    public function store(Request $request)
    {
        $article = Article::create($request->all());
        return redirect('articles');
    }

    public function show(Article $article)
    {
        return view('show-article', compact('article'));
    }

    public function edit(Article $article)
    {
        return view('edit-article', compact('article'));
    }

    public function update(Request $request, Article $article)
    {

        $article = $article->update($request->all());
        return redirect('articles');
    }

    public function delete(Article $article)
    {
        $article = $article->delete();
        return redirect('articles');
    }
}
