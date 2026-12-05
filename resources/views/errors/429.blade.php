@extends('errors.layout')

@section('title', 'Too many requests')
@section('code', '429')
@section('heading', 'Slow down')
@section('message', 'You have made too many requests. Please wait a moment and try again.')