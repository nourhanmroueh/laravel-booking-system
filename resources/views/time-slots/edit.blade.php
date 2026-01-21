@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Edit Time Slot</h3>

    <form method="POST" action="{{ route('time-slots.update', $slot) }}">
        @csrf
        @method('PUT')
        @include('time_slots.form')
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('time-slots.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
