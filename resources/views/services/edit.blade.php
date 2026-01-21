@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Edit Service</h3>

    <form method="POST" action="{{ route('services.update', $service) }}">
        @csrf
        @method('PUT')
        @include('services.form')
        <button class="btn btn-primary">Update</button>
        <a href="{{ route('services.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
