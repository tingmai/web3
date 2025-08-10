@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<h1>Checkout</h1>
<form class="row g-3" method="POST" action="{{ route('checkout.process') }}">
  @csrf
  <div class="col-md-6">
    <label class="form-label">First name</label>
    <input type="text" name="first_name" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">Last name</label>
    <input type="text" name="last_name" class="form-control" required>
  </div>
  <div class="col-12">
    <label class="form-label">Email</label>
    <input type="email" name="email" class="form-control" required>
  </div>
  <div class="col-12">
    <label class="form-label">Address</label>
    <input type="text" name="address" class="form-control" required>
  </div>
  <div class="col-md-6">
    <label class="form-label">City</label>
    <input type="text" name="city" class="form-control" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">State</label>
    <input type="text" name="state" class="form-control" required>
  </div>
  <div class="col-md-3">
    <label class="form-label">Postal code</label>
    <input type="text" name="postal_code" class="form-control" required>
  </div>

  <div class="col-12">
    <label class="form-label">Payment method</label>
    <select name="payment_method" class="form-select" required>
      <option value="card">Credit/Debit Card</option>
      <option value="paypal">PayPal</option>
    </select>
  </div>

  <div class="col-12 text-end">
    <button class="btn btn-primary btn-lg" type="submit">Pay now</button>
  </div>
</form>
@endsection