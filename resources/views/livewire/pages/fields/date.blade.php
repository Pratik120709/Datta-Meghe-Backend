{{-- <input type="date"
    class="form-control mb-2"
    wire:model="content.{{ $group }}{{ isset($index) ? '.' . $index : '' }}.{{ $field['name'] }}"> --}}


<div class="mb-2">

    @php
        // Build proper model path
        if (isset($index)) {
            $modelPath = "content.{$block['group']}.{$index}.{$field['name']}";
        } else {
            $modelPath = "content.{$block['group']}.{$field['name']}";
        }
    @endphp

    <input type="date" class="form-control" wire:model="{{ $modelPath }}">

</div>
