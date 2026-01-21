@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Create Staff</h3>

    <form method="POST" action="{{ route('staff.store') }}">
        @csrf
        @include('staff.form')
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('staff.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
