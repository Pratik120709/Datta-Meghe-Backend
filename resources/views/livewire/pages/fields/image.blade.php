<div class="mb-3">

    @if (!empty($field['label']))
        <label class="form-label">
            {{ $field['label'] }}
        </label>
    @endif

    {{-- FILE INPUT --}}
    @if(isset($index))
        <input type="file"
            class="form-control"
            wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
    @else
        <input type="file"
            class="form-control"
            wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
    @endif


    {{-- IMAGE PREVIEW --}}
   @php
    if(isset($index)){
        $value = $content[$block['group']][$index][$field['name']] ?? null;
    } else {
        $value = $content[$block['group']][$field['name']] ?? null;
    }

    // If stored as array, take first item
    if(is_array($value)){
        $value = $value[0] ?? null;
    }
@endphp


{{-- 1️⃣ New Uploaded Image --}}
@if($value instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
    <div class="mt-2">
        <img src="{{ $value->temporaryUrl() }}"
             width="120"
             class="rounded shadow">
    </div>

{{-- 2️⃣ Already Saved Image --}}
@elseif(is_string($value) && !empty($value))
    <div class="mt-2">
        <img src="{{ $value }}"
             width="120"
             class="rounded shadow">
    </div>
@endif

</div>