<select class="form-control mb-2"
    wire:model="content.{{ $group }}{{ isset($index) ? '.' . $index : '' }}.{{ $field['name'] }}">

    <option value="">-- Select --</option>

    @if (!empty($field['source']))
        @foreach ($this->getSelectOptions($field['source']) as $value => $label)
            <option value="{{ $value }}">{{ $label }}</option>
        @endforeach
    @else
        @foreach ($field['options'] ?? [] as $option)
            <option value="{{ $option }}">{{ ucfirst($option) }}</option>
        @endforeach
    @endif
</select>
