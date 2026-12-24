@extends('layouts.app')
@section('titulo', 'Animais para adoção')
@section('conteudo')
<h1>Animais para adoção</h1>
@if ($animais->isEmpty())
    <p>Nenhum animal encontrado.</p>
@else
    <div class="grid">
        @foreach ($animais as $animal) @include('animais._card', ['animal' => $animal]) @endforeach
    </div>
@endif
@endsection
