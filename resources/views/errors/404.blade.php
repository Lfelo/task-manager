@extends('layouts.app') {{-- Assumes you have a base layout --}}

@section('content')
<div class="container text-center py-5">
    <h1 class="display-1">404</h1>
    <p class="lead">Page Not Found</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Return Home</a>
</div>
@endsection