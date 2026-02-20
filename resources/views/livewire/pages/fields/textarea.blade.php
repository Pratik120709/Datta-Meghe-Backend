<div class="mb-3">
    @if (!empty($field['label']))
        <label class="form-label">
            {{ $field['label'] }}
        </label>
    @endif

    <textarea class="form-control"
        wire:model="content.{{ $group }}{{ isset($index) ? '.' . $index : '' }}.{{ $field['name'] }}">
    </textarea>
</div>
