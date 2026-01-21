@if(!isset($staff))
<div class="form-group">
    <label>User</label>
    <select name="user_id" class="form-control" required>
        <option value="">Select user</option>
        @foreach($users as $user)
            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
        @endforeach
    </select>
</div>
@endif

<div class="form-group">
    <label>Job Title</label>
    <input type="text" name="job_title"
           class="form-control"
           value="{{ old('job_title', $staff->job_title ?? '') }}">
</div>

<div class="form-group">
    <label>Services</label>
    @foreach($services as $service)
        <div class="form-check">
            <input type="checkbox"
                   name="services[]"
                   value="{{ $service->id }}"
                   class="form-check-input"
                   {{ isset($staff) && $staff->services->contains($service->id) ? 'checked' : '' }}>
            <label class="form-check-label">{{ $service->name }}</label>
        </div>
    @endforeach
</div>

<div class="form-check mb-3">
    <input type="checkbox" name="is_active" value="1"
           class="form-check-input"
           {{ old('is_active', $staff->is_active ?? true) ? 'checked' : '' }}>
    <label class="form-check-label">Active</label>
</div>
