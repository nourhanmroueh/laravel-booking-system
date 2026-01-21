<select name="staff_id" class="form-control">
    @foreach($staff as $member)
        <option value="{{ $member->id }}"
            {{ ($selectedStaff == $member->id) ? 'selected' : '' }}>
            {{ $member->user->name }}
        </option>
    @endforeach
</select>
