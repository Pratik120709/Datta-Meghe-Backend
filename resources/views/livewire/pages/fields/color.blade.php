<input type="color"
    class="form-control form-control-color mb-2"
    wire:model="content.{{ $group }}{{ isset($index) ? '.' . $index : '' }}.{{ $field['name'] }}">
