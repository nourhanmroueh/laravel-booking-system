@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Edit Staff</h3>

    <form method="POST" action="{{ route('staff.update', $staff) }}">
        @csrf
        @method('PUT')
        @include('staff.form')
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('staff.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
