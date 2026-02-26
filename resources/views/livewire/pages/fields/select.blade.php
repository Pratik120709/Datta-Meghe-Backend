<select class="form-control mb-2"
    @if(isset($index))
        wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"
    @else
        wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
    @endif
>

    <option value="">-- Select --</option>

    @if (!empty($field['source']))
        @foreach ($this->getSelectOptions($field['source']) as $value => $label)
            <option value="{{ $value }}">{{ $label }}</option>
        @endforeach
    @else
        @foreach ($field['options'] ?? [] as $option)
            <option value="{{ $option }}">
                {{ ucfirst($option) }}
            </option>
        @endforeach
    @endif

</select>





{{-- <select class="form-control mb-2"
    @if(isset($index))
        wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"
    @else
        wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
    @endif
>

    <option value="">-- Select --</option>

    @if (!empty($field['source']))
        @foreach ($this->getSelectOptions($field['source']) as $value => $label)
            <option value="{{ $value }}">{{ $label }}</option>
        @endforeach
    @else
        @foreach ($field['options'] ?? [] as $option)
            <option value="{{ $option }}">
                {{ ucfirst($option) }}
            </option>
        @endforeach
    @endif

</select> --}}