{{-- <div class="mb-3">
    @if (!empty($field['label']))
        <label class="form-label">
            {{ $field['label'] }}
        </label>
    @endif

    <textarea class="form-control"
        wire:model="content.{{ $group }}{{ isset($index) ? '.' . $index : '' }}.{{ $field['name'] }}">
    </textarea>
</div> --}}
<div class="mb-3">
    @if (!empty($field['label']))
        <label class="form-label">
            {{ $field['label'] }}
        </label>
    @endif

    @if(isset($index))
        <textarea class="form-control"
            wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
        </textarea>
    @else
        <textarea class="form-control"
            wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
        </textarea>
    @endif
</div>