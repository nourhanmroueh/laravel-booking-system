@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Create Time Slot</h3>

    <form method="POST" action="{{ route('time-slots.store') }}">
        @csrf
        @include('time_slots.form')
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('time-slots.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
