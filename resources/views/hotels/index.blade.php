@extends('layouts.app')

@section('content')
<h3>Daftar Hotel</h3>

<table class="table table-bordered">
    <tr>
        <th>Nama Hotel</th>
        <th>Alamat</th>
        <th>Aksi</th>
    </tr>
    @foreach ($hotels as $hotel)
    <tr>
        <td>{{ $hotel->name }}</td>
        <td>{{ $hotel->address }}</td>
        <td>
            <a href="/hotels/{{ $hotel->id }}/rooms" class="btn btn-primary btn-sm">
                Lihat Kamar
            </a>
        </td>
    </tr>
    @endforeach
</table>
@endsection
