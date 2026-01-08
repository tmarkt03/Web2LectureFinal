<?php

namespace App\Http\Controllers;

use App\Models\Notebook;
use Illuminate\Http\Request;

class Crud extends Controller
{
    public function index()
    {
        $notebooks = Notebook::all();
        return view("crud", compact('notebooks'));
    }

    public function create()
    {
        return view('create-crud');
    }

    public function store(Request $request)
    {
        $notebooks = Notebook::create($request->all());
        return redirect('notebooks');
    }

    public function show(Notebook $notebook)
    {
        return view('show-crud', compact('notebook'));
    }

    public function edit(Notebook $notebook)
    {
        return view('edit-crud', compact('notebook'));
    }

    public function update(Request $request, Notebook $notebook)
    {

        $notebook = $notebook->update($request->all());
        return redirect('notebooks/crud');
    }

    public function delete(Notebook $notebook)
    {
        $notebook = $notebook->delete();
        return redirect('notebooks/crud');
    }
}
