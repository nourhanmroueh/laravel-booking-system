@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h3>Time Slots</h3>
        <a href="{{ route('time-slots.create') }}" class="btn btn-primary">
            Add Slot
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Staff</th>
            <th>Date</th>
            <th>Time</th>
            <th>Status</th>
            <th width="160">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($slots as $slot)
            <tr>
                <td>{{ $slot->staff->user->name }}</td>
                <td>{{ $slot->date }}</td>
                <td>{{ $slot->start_time }} - {{ $slot->end_time }}</td>
                <td>
                    @if($slot->is_available)
                        <span class="badge badge-success">Available</span>
                    @else
                        <span class="badge badge-secondary">Unavailable</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('time-slots.edit', $slot) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('time-slots.destroy', $slot) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete slot?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>

</div>
@endsection
