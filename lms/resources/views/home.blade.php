@extends('layouts.app')

@section('title', 'Home')

@section('content')
<h1 class="mb-4">Welcome back</h1>
<p class="text-muted">Pick up where you left off, or discover something new.</p>

<h3 class="mt-5 mb-3">Featured courses</h3>
<div class="row g-3">
  @foreach(($courses ?? [
    ['title' => 'Laravel for Beginners', 'instructor' => 'Jane Doe', 'price' => 49, 'slug' => 'laravel-for-beginners'],
    ['title' => 'Advanced PHP Patterns', 'instructor' => 'John Smith', 'price' => 59, 'slug' => 'advanced-php-patterns'],
    ['title' => 'Intro to SQL', 'instructor' => 'Alex Chen', 'price' => 39, 'slug' => 'intro-to-sql'],
  ]) as $course)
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