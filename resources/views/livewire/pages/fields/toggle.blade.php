<div class="form-check form-switch mb-3">

    <label class="form-check-label">
        {{ $field['label'] ?? ucfirst($field['name']) }}
    </label>

    @if(isset($index))
        <input type="checkbox"
               class="form-check-input"
               wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
    @else
        <input type="checkbox"
               class="form-check-input"
               wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
    @endif

</div>