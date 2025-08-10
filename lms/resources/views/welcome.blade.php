@extends('layouts.app')

@section('title', 'Welcome')

@section('content')
<div class="p-5 mb-4 bg-body-tertiary rounded-3">
  <div class="container py-5">
    <h1 class="display-5 fw-bold">Learn new skills. Grow your career.</h1>
    <p class="col-md-8 fs-5 mt-3">High-quality courses from expert instructors. Join thousands of learners advancing their careers.</p>
    <div class="mt-4">
      <a href="{{ route('register') }}" class="btn btn-primary btn-lg me-2">Get started</a>
      <a href="{{ route('courses.index') }}" class="btn btn-outline-primary btn-lg">Browse courses</a>
    </div>
  </div>
</div>

<h2 class="mb-3">Popular categories</h2>
<div class="row g-3">
  <div class="col-md-4"><div class="card h-100"><div class="card-body"><h5 class="card-title">Web Development</h5><p class="card-text">HTML, CSS, JavaScript, Laravel, React</p></div></div></div>
  <div class="col-md-4"><div class="card h-100"><div class="card-body"><h5 class="card-title">Data Science</h5><p class="card-text">Python, SQL, Machine Learning</p></div></div></div>
  <div class="col-md-4"><div class="card h-100"><div class="card-body"><h5 class="card-title">Business</h5><p class="card-text">Marketing, Finance, Management</p></div></div></div>
</div>
@endsection