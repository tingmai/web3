@extends('layouts.app')

@section('title', 'Cart')

@section('content')
<h1>Your Cart</h1>
@php $items = $items ?? [
  ['title' => 'Laravel for Beginners', 'price' => 49, 'qty' => 1],
  ['title' => 'Intro to SQL', 'price' => 39, 'qty' => 2],
]; @endphp

@if(empty($items))
  <p>Your cart is empty. <a href="{{ route('courses.index') }}">Browse courses</a>.</p>
@else
  <div class="table-responsive">
    <table class="table align-middle">
      <thead>
        <tr>
          <th>Course</th>
          <th class="text-end">Price</th>
          <th class="text-center" style="width: 140px">Qty</th>
          <th class="text-end">Subtotal</th>
          <th></th>
        </tr>
      </thead>
      <tbody>
        @php $total = 0; @endphp
        @foreach($items as $idx => $item)
        @php $subtotal = $item['price'] * $item['qty']; $total += $subtotal; @endphp
        <tr>
          <td>{{ $item['title'] }}</td>
          <td class="text-end">${{ number_format($item['price'], 2) }}</td>
          <td class="text-center">
            <form method="POST" action="{{ route('cart.update') }}" class="d-inline-flex gap-2 justify-content-center">
              @csrf
              <input type="hidden" name="index" value="{{ $idx }}"/>
              <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" class="form-control form-control-sm" style="width:80px"/>
              <button class="btn btn-sm btn-outline-secondary" type="submit">Update</button>
            </form>
          </td>
          <td class="text-end">${{ number_format($subtotal, 2) }}</td>
          <td class="text-end">
            <form method="POST" action="{{ route('cart.remove') }}">
              @csrf
              <input type="hidden" name="index" value="{{ $idx }}"/>
              <button class="btn btn-sm btn-outline-danger" type="submit">Remove</button>
            </form>
          </td>
        </tr>
        @endforeach
      </tbody>
      <tfoot>
        <tr>
          <th colspan="3" class="text-end">Total</th>
          <th class="text-end">${{ number_format($total, 2) }}</th>
          <th></th>
        </tr>
      </tfoot>
    </table>
  </div>

  <div class="text-end">
    <a href="{{ route('checkout.index') }}" class="btn btn-primary btn-lg">Checkout</a>
  </div>
@endif
@endsection