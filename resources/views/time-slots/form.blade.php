<div class="form-group">
    <label>Staff</label>
    <select name="staff_id" class="form-control" required>
        @foreach($staff as $member)
            <option value="{{ $member->id }}"
                {{ old('staff_id', $slot->staff_id ?? '') == $member->id ? 'selected' : '' }}>
                {{ $member->user->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="form-group">
    <label>Date</label>
    <input type="date" name="date"
           class="form-control"
           value="{{ old('date', $slot->date ?? '') }}" required>
</div>

<div class="form-group">
    <label>Start Time</label>
    <input type="time" name="start_time"
           class="form-control"
           value="{{ old('start_time', $slot->start_time ?? '') }}" required>
</div>

<div class="form-group">
    <label>End Time</label>
    <input type="time" name="end_time"
           class="form-control"
           value="{{ old('end_time', $slot->end_time ?? '') }}" required>
</div>

<div class="form-check mb-3">
    <input type="checkbox" name="is_available" value="1"
           class="form-check-input"
           {{ old('is_available', $slot->is_available ?? true) ? 'checked' : '' }}>
    <label class="form-check-label">Available</label>
</div>
