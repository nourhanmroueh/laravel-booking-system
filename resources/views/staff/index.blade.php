@extends('layouts.admin')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between mb-3">
        <h3>Staff</h3>
        <a href="{{ route('staff.create') }}" class="btn btn-primary">
            Add Staff
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Name</th>
            <th>Job Title</th>
            <th>Services</th>
            <th>Status</th>
            <th width="160">Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach($staff as $member)
            <tr>
                <td>{{ $member->user->name }}</td>
                <td>{{ $member->job_title ?? '-' }}</td>
                <td>
                    @foreach($member->services as $service)
                        <span class="badge badge-info">{{ $service->name }}</span>
                    @endforeach
                </td>
                <td>
                    @if($member->is_active)
                        <span class="badge badge-success">Active</span>
                    @else
                        <span class="badge badge-secondary">Inactive</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('staff.edit', $member) }}"
                       class="btn btn-sm btn-warning">Edit</a>

                    <form action="{{ route('staff.destroy', $member) }}"
                          method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger"
                                onclick="return confirm('Delete staff?')">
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
