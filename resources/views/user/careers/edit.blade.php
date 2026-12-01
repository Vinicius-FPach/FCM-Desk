@extends('layouts.user')

@section('title')
Modificar Carreira
@endsection
@section('content')

<x-career-form :action="route('user.careers.update', ['id' => $career['id']])" :career="$career" method="POST"/>
    
@endsection