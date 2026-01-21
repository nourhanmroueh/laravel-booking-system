<div class="form-group">
    <label>Name</label>
    <input type="text" name="name"
           class="form-control"
           value="{{ old('name', $service->name ?? '') }}" required>
</div>

<div class="form-group">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description', $service->description ?? '') }}</textarea>
</div>

<div class="form-group">
    <label>Duration (minutes)</label>
    <input type="number" name="duration_minutes"
           class="form-control"
           value="{{ old('duration_minutes', $service->duration_minutes ?? '') }}" required>
</div>

<div class="form-group">
    <label>Price</label>
    <input type="number" step="0.01" name="price"
           class="form-control"
           value="{{ old('price', $service->price ?? '') }}">
</div>

<div class="form-check mb-3">
    <input type="checkbox" name="is_active" value="1"
           class="form-check-input"
           {{ old('is_active', $service->is_active ?? true) ? 'checked' : '' }}>
    <label class="form-check-label">Active</label>
</div>
