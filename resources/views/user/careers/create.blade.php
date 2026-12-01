@extends('layouts.user')

@section('title')
Criar Carreira
@endsection
@section('content')

    <x-career-form :action="route('user.careers.store')" />
    
@endsection