<?php

namespace App\Http\Controllers;

use App\Models\Notebook;
use Illuminate\Http\Request;
use App\Models\Processor;
use App\Models\Opsystem;

class NotebookController extends Controller
{
    public function index()
    {
        $notebooks = Notebook::with(['processor', 'opsystem'])->get();
        return view('notebooks', compact('notebooks'));
    }
    public function chart()
    {
        $data = Notebook::table('notebook')
            ->select('manufacturer', Notebook::raw('COUNT(*) as total'))
            ->groupBy('manufacturer')
            ->get();

        $labels = $data->pluck('manufacturer');
        $values = $data->pluck('total');

        return view('chart', compact('labels', 'values'));
    }
    public function create()
    {
        return view('notebooks.create', [
            'processors' => Processor::all(),
            'opsystems' => Opsystem::all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'manufacturer' => 'required',
            'type' => 'required',
            'display' => 'required|numeric',
            'memory' => 'required|integer',
            'harddisk' => 'required|integer',
            'videocontroller' => 'required',
            'price' => 'required|numeric',
            'processorid' => 'required',
            'opsystemid' => 'required',
            'pieces' => 'required|integer',
        ]);

        Notebook::create($request->all());

        return redirect()->route('notebooks.index');
    }

    public function edit(Notebook $notebook)
    {
        return view('notebooks.edit', [
            'notebook' => $notebook,
            'processors' => Processor::all(),
            'opsystems' => Opsystem::all(),
        ]);
    }

    public function update(Request $request, Notebook $notebook)
    {
        $notebook->update($request->all());
        return redirect()->route('notebooks.index');
    }

    public function destroy(Notebook $notebook)
    {
        $notebook->delete();
        return redirect()->route('notebooks.index');
    }
}
