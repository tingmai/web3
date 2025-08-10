@extends('layouts.app')

@section('title', 'Contact')

@section('content')
<h1>Contact us</h1>
<p class="text-muted">Have a question? Send us a message and we will get back to you soon.</p>
<form class="row g-3" method="POST" action="#">
  @csrf
  <div class="col-md-6">
    <label class="form-label">Name</label>
    <input type="text" name="name" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="col-12">
    <label class="form-label">Message</label>
    <textarea name="message" class="form-control" rows="5" required></textarea>
  </div>
  <div class="col-12">
    <button class="btn btn-primary" type="submit">Send message</button>
  </div>
</form>
@endsection