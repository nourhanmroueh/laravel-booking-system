@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <h3 class="mb-3">Bookings</h3>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error message --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Empty state --}}
    @if($bookings->isEmpty())
        <div class="alert alert-info">
            No bookings found.
        </div>
    @else

        <table class="table table-bordered table-hover">
            <thead class="thead-light">
                <tr>
                    <th>User</th>
                    <th>Service</th>
                    <th>Staff</th>
                    <th>Date & Time</th>
                    <th>Status</th>
                    <th width="220">Actions</th>
                </tr>
            </thead>

            <tbody>
            @foreach($bookings as $booking)
                <tr>
                    <td>{{ $booking->user->name }}</td>

                    <td>{{ $booking->service->name }}</td>

                    <td>{{ $booking->staff->user->name }}</td>

                    <td>
                        {{ $booking->timeSlot->date }}<br>
                        <small class="text-muted">
                            {{ $booking->timeSlot->start_time }} – {{ $booking->timeSlot->end_time }}
                        </small>
                    </td>

                    <td>
                        <span class="badge badge-{{ 
                            $booking->status === 'confirmed' ? 'success' :
                            ($booking->status === 'cancelled' ? 'danger' : 'warning')
                        }}">
                            @if($booking->status === 'confirmed')
                                ✔ Confirmed
                            @elseif($booking->status === 'cancelled')
                                ✖ Cancelled
                            @else
                                ⏳ Pending
                            @endif
                        </span>
                    </td>

                    <td>
                        {{-- Confirm --}}
                        @can('confirm', $booking)
                            @if($booking->status === 'pending')
                                <form method="POST"
                                      action="{{ route('bookings.confirm', $booking) }}"
                                      class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">
                                        <i class="fas fa-check"></i> Confirm
                                    </button>
                                </form>
                            @endif
                        @endcan

                        {{-- Cancel --}}
                        @can('cancel', $booking)
                            @if($booking->status !== 'cancelled')
                                <form method="POST"
                                      action="{{ route('bookings.cancel', $booking) }}"
                                      class="d-inline">
                                    @csrf
                                    <button type="submit"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Cancel this booking?')">
                                        <i class="fas fa-times"></i> Cancel
                                    </button>
                                </form>
                            @endif
                        @endcan

                        {{-- Viewer / No permissions --}}
                        @cannot('confirm', $booking)
                            @cannot('cancel', $booking)
                                <span class="text-muted">No actions</span>
                            @endcannot
                        @endcannot
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>

    @endif

</div>
@endsection
