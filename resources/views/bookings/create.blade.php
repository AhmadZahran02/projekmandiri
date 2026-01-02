@extends('layouts.app')

@section('content')
<h3>Booking Kamar {{ $room->room_number }}</h3>

<form method="POST" action="/booking">
    @csrf

    <input type="hidden" name="room_id" value="{{ $room->id }}">

    <div class="mb-3">
        <label>Nama Pemesan</label>
        <input type="text" name="customer_name" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tanggal Check In</label>
        <input type="date" name="check_in" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Tanggal Check Out</label>
        <input type="date" name="check_out" class="form-control" required>
    </div>

    <button class="btn btn-primary">Booking</button>
</form>
@endsection
