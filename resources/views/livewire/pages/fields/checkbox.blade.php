<div class="form-check mb-2">
    <input type="checkbox" class="form-check-input"
        wire:model="content.{{ $group }}{{ isset($index) ? '.' . $index : '' }}.{{ $field['name'] }}"
        value="1">
    <label class="form-check-label">
        {{ $field['label'] ?? ucfirst($field['name']) }}
    </label>
</div>
