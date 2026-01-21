@extends('layouts.admin')

@section('content')
<form method="GET" class="mb-4">
    <div class="row">

        <div class="col-md-4">
            <label>Staff</label>
            <select name="staff_id" class="form-control">
                <option value="">All staff</option>
                @foreach($staff as $member)
                    <option value="{{ $member->id }}"
                        {{ $selectedStaff == $member->id ? 'selected' : '' }}>
                        {{ $member->user->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label>Date</label>
            <input type="date"
                   name="date"
                   class="form-control"
                   value="{{ $selectedDate }}">
        </div>

        <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-primary">
                Filter
            </button>
        </div>

    </div>
</form>

<div class="container-fluid">

    <h3 class="mb-4">Availability Calendar</h3>

    @foreach($slotsByDate as $date => $slots)
        <div class="card mb-4">
            <div class="card-header">
                <strong>{{ \Carbon\Carbon::parse($date)->format('l, d M Y') }}</strong>
            </div>

            <div class="card-body p-0">
                <table class="table table-bordered mb-0">
                    <thead>
                    <tr>
                        <th>Staff</th>
                        <th>Time</th>
                        <th>Status</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($slots as $slot)
                        <tr>
                            <td>{{ $slot->staff->user->name }}</td>
                            <td>
                                {{ $slot->start_time }} – {{ $slot->end_time }}
                            </td>
                            <td>
                                @if($slot->is_available)
                                    <span class="badge badge-success">Available</span>
                                @else
                                    <span class="badge badge-danger">Booked</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endforeach

</div>
@endsection
