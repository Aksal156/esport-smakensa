@extends('layouts.app')

@section('title', 'Home - E-Sport SMAKENSA')

@section('content')
    @include('components.home.hero-section')
    @include('components.home.stats-badges')
    @include('components.home.upcoming-events')
    @include('components.home.legality-section')
@endsection
