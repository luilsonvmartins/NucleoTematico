<?php

namespace App\Http\Controllers;

use App\Models\Animal;
use Illuminate\Http\Request;

class AnimalController extends Controller
{
    public function index()
    {
        $animais = Animal::whereIn('status', ['disponivel', 'em_tratamento'])->latest()->get();

        return view('animais.index', compact('animais'));
    }

    public function show(Animal $animal)
    {
        return view('animais.show', compact('animal'));
    }

    public function create()
    {
        return view('animais.create');
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome'      => 'required|string|max:80',
            'especie'   => 'required|in:' . implode(',', array_keys(Animal::ESPECIES)),
            'sexo'      => 'required|in:' . implode(',', array_keys(Animal::SEXOS)),
            'porte'     => 'required|in:' . implode(',', array_keys(Animal::PORTES)),
            'idade'     => 'nullable|string|max:40',
            'descricao' => 'nullable|string|max:2000',
            'status'    => 'required|in:' . implode(',', array_keys(Animal::STATUS)),
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ], $this->mensagens());

        if ($request->hasFile('foto')) {
            $dados['foto'] = $request->file('foto')->store('animais', 'public');
        }

        Animal::create($dados);

        return redirect()->route('animais.index')->with('sucesso', 'Animal cadastrado com sucesso!');
    }
}
