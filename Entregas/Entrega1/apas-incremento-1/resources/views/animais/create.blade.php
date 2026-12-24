@extends('layouts.app')
@section('titulo', 'Novo animal')
@section('conteudo')
<h1>Cadastrar animal</h1>

<form method="POST" enctype="multipart/form-data" class="card" action="{{ route('animais.store') }}">
    @csrf

    <div class="linha2">
        <div class="campo"><label>Nome *</label><input type="text" name="nome" value="{{ old('nome') }}" required></div>
        <div class="campo"><label>Idade</label><input type="text" name="idade" value="{{ old('idade') }}" placeholder="ex.: 2 anos"></div>
    </div>
    <div class="linha2">
        <div class="campo">
            <label>Espécie *</label>
            <select name="especie">
                @foreach (\App\Models\Animal::ESPECIES as $k => $v)
                    <option value="{{ $k }}" @selected(old('especie', 'cachorro') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="campo">
            <label>Sexo *</label>
            <select name="sexo">
                @foreach (\App\Models\Animal::SEXOS as $k => $v)
                    <option value="{{ $k }}" @selected(old('sexo', 'macho') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="campo">
            <label>Porte *</label>
            <select name="porte">
                @foreach (\App\Models\Animal::PORTES as $k => $v)
                    <option value="{{ $k }}" @selected(old('porte', 'medio') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div class="campo">
            <label>Status *</label>
            <select name="status">
                @foreach (\App\Models\Animal::STATUS as $k => $v)
                    <option value="{{ $k }}" @selected(old('status', 'disponivel') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
    </div>
    <div class="campo"><label>Descrição</label><textarea name="descricao">{{ old('descricao') }}</textarea></div>
    <div class="campo">
        <label>Foto (JPG, PNG ou WEBP, até 3 MB)</label>
        <input type="file" name="foto" accept="image/*">
    </div>
    <button class="btn btn-verde" type="submit">Salvar</button>
    <a class="btn btn-cinza" href="{{ route('animais.index') }}">Cancelar</a>
</form>
@endsection
