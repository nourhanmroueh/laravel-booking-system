@extends('layouts.admin')

@section('content')
<div class="container-fluid">
    <div class="row">

        <div class="col-md-4">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3>{{ $bookingsCount }}</h3>
                    <p>Bookings</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3>{{ $servicesCount }}</h3>
                    <p>Services</p>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $staffCount }}</h3>
                    <p>Staff</p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
