@extends('errors.layout')

@section('title', 'Page not found')
@section('code', '404')
@section('heading', 'Page not found')
@section('message', 'That page does not exist or has moved.')
@section('extra')<a href="/menu">See the menu</a>@endsection