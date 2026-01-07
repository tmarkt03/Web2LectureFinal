<?php

namespace App\Http\Controllers;

use App\Models\Notebook;
use Illuminate\Http\Request;

class NotebookController extends Controller
{
    public function index()
    {
        $notebooks = Notebook::with(['processor', 'opsystem'])->get();
        return view('notebooks', compact('notebooks'));
    }
}
