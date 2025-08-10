@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="d-flex align-items-center justify-content-between mb-3">
  <h1 class="mb-0">All Courses</h1>
  <form class="d-flex" method="GET" action="{{ route('courses.index') }}">
    <input type="search" name="q" class="form-control me-2" placeholder="Search courses" value="{{ request('q') }}"/>
    <button class="btn btn-outline-primary" type="submit">Search</button>
  </form>
</div>

<div class="row g-3">
  @php $list = $courses ?? [
    ['title' => 'Laravel for Beginners', 'instructor' => 'Jane Doe', 'price' => 49, 'slug' => 'laravel-for-beginners'],
    ['title' => 'Advanced PHP Patterns', 'instructor' => 'John Smith', 'price' => 59, 'slug' => 'advanced-php-patterns'],
    ['title' => 'Intro to SQL', 'instructor' => 'Alex Chen', 'price' => 39, 'slug' => 'intro-to-sql'],
    ['title' => 'Mastering Tailwind CSS', 'instructor' => 'Sam Lee', 'price' => 45, 'slug' => 'mastering-tailwind-css'],
    ['title' => 'React from Zero to Hero', 'instructor' => 'Priya Patel', 'price' => 69, 'slug' => 'react-from-zero-to-hero'],
    ['title' => 'Docker for Developers', 'instructor' => 'Mohammed Ali', 'price' => 55, 'slug' => 'docker-for-developers'],
  ]; @endphp

  @foreach($list as $course)
  <div class="col-md-4">
    <div class="card h-100">
      <img src="https://picsum.photos/seed/{{ Str::slug($course['slug']) }}/600/300" class="card-img-top" alt="{{ $course['title'] }}"/>
      <div class="card-body d-flex flex-column">
        <h5 class="card-title">{{ $course['title'] }}</h5>
        <p class="text-muted mb-2">by {{ $course['instructor'] }}</p>
        <div class="mt-auto d-flex align-items-center justify-content-between">
          <span class="fw-semibold">${{ number_format($course['price'], 2) }}</span>
          <a href="{{ route('courses.show', $course['slug']) }}" class="btn btn-sm btn-primary">View</a>
        </div>
      </div>
    </div>
  </div>
  @endforeach
</div>
@endsection