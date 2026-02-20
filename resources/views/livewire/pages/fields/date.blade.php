<input type="date"
    class="form-control mb-2"
    wire:model="content.{{ $group }}{{ isset($index) ? '.' . $index : '' }}.{{ $field['name'] }}">
