@extends('layouts.app')

@section('content')
<h3>Daftar Kamar</h3>

<table class="table table-striped">
    <tr>
        <th>No Kamar</th>
        <th>Harga</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

    @foreach ($rooms as $room)
    <tr>
        <td>{{ $room->room_number }}</td>
        <td>Rp {{ number_format($room->price) }}</td>
        <td>{{ $room->status }}</td>
        <td>
            @if($room->status == 'available')
            <a href="/booking/{{ $room->id }}" class="btn btn-success btn-sm">
                Booking
            </a>
            @endif
        </td>
    </tr>
    @endforeach
</table>
@endsection
