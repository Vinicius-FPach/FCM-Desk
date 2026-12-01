@extends('layouts.user')

@section('title')
Detalhes da Carreira
@endsection
@section('content')
<a href="{{ route('user.careers.edit', ['id' => $career['id']]) }}">Editar</a>
<p>
    <strong>ID:</strong> {{ $career['id'] }}
</p>

<p>
    <strong>Nome:</strong> {{ $career['name'] }}
</p>
<a class="inline-flex rounded border-0 bg-red-500 px-4 py-1 text-white hover:bg-red-600 focus:outline-none"
                href="#">Excluir Carreira</a>
@endsection