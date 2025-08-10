@extends('layouts.app')

@section('title', ($course['title'] ?? 'Course'))

@section('content')
@php
  $course = $course ?? [
    'title' => $slug ?? 'Sample Course',
    'instructor' => 'Jane Doe',
    'price' => 49,
    'description' => 'Comprehensive, project-based learning experience.',
    'lessons' => [
      'Introduction', 'Getting Started', 'Core Concepts', 'Project Setup', 'Building Features', 'Deployment'
    ],
  ];
@endphp

<div class="row g-4">
  <div class="col-md-8">
    <img src="https://picsum.photos/seed/{{ Str::slug($course['title']) }}/1000/400" alt="{{ $course['title'] }}" class="img-fluid rounded mb-3"/>
    <h1 class="mb-2">{{ $course['title'] }}</h1>
    <p class="text-muted">by {{ $course['instructor'] }}</p>
    <p>{{ $course['description'] }}</p>

    <h4 class="mt-4">Curriculum</h4>
    <ol class="list-group list-group-numbered">
      @foreach($course['lessons'] as $lesson)
      <li class="list-group-item">{{ $lesson }}</li>
      @endforeach
    </ol>
  </div>
  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <span class="h4 mb-0">${{ number_format($course['price'], 2) }}</span>
        </div>
        <form method="POST" action="{{ route('cart.add') }}">
          @csrf
          <input type="hidden" name="course" value="{{ $course['title'] }}"/>
          <button type="submit" class="btn btn-primary w-100">Add to cart</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection