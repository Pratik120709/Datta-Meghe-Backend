{{-- <div class="mb-3">
    @if (!empty($field['label']))
        <label class="form-label">
            {{ $field['label'] }}
        </label>
    @endif

    <input type="text"
        class="form-control"
        wire:model="content.{{ $group }}{{ isset($index) ? '.' . $index : '' }}.{{ $field['name'] }}">
</div> --}}


<div class="mb-1">

    {{-- LABEL --}}
    @if(!empty($field['label']))
        <label class="form-label">
            {{ $field['label'] }}
        </label>
    @endif

    {{-- INPUT --}}
    @if(isset($index))
        <input type="text"
            class="form-control"
            wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
    @else
        <input type="text"
            class="form-control"
            wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
    @endif

</div>