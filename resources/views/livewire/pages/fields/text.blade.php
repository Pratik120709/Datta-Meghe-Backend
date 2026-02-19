<input type="text"
    class="form-control mb-2"
    placeholder="{{ $field['label'] ?? '' }}"
    wire:model="content.{{ $group }}{{ isset($index) ? '.' . $index : '' }}.{{ $field['name'] }}">
