@php
    // Decide model path (repeatable vs normal)
    $modelPath = isset($index)
        ? "content.$group.$index.{$field['name']}"
        : "content.$group.{$field['name']}";

    // Get existing value
    $value = isset($index)
        ? ($row[$field['name']] ?? null)
        : ($content[$group][$field['name']] ?? null);
@endphp

<div class="mb-3">

    @if (!empty($field['label']))
        <label class="form-label">{{ $field['label'] }}</label>
    @endif

    {{-- IMAGE PREVIEW --}}
    @if ($value)
        <div class="mb-2">
            @if ($value instanceof \Livewire\TemporaryUploadedFile)
                <img src="{{ $value->temporaryUrl() }}" width="120" class="d-block mb-1">
            @elseif (is_string($value))
                <img src="{{ asset('storage/'.$value) }}" width="120" class="d-block mb-1">
            @endif
        </div>
    @endif

    {{-- FILE INPUT --}}
    <input
        type="file"
        class="form-control"
        wire:model.defer="{{ $modelPath }}"
        accept="image/*"
    >
</div>
