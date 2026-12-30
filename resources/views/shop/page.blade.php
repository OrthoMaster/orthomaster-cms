@extends('shop.layouts.app')
@section('title', $title)

@section('content')
    <div class="wrap page page-narrow"><h1>{{ $title }}</h1><div class="text">{!! nl2br(e($text)) !!}</div></div>
@endsection
