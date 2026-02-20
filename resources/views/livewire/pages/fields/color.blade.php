<div class="mb-3">

    {{-- LABEL --}}
    @if(!empty($field['label']))
        <label class="form-label fw-semibold">
            {{ $field['label'] }}
        </label>
    @endif

    {{-- COLOR INPUT --}}
    @if(isset($index))
        <input type="color"
            class="form-control form-control-color"
            wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
    @else
        <input type="color"
            class="form-control form-control-color"
            wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
    @endif

</div>