@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <h3>Create Service</h3>

    <form method="POST" action="{{ route('services.store') }}">
        @csrf
        @include('services.form')
        <button class="btn btn-primary">Save</button>
        <a href="{{ route('services.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
