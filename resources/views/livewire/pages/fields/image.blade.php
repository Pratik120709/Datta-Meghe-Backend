<div class="mb-3">

    {{-- LABEL --}}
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


    {{-- IMAGE PREVIEW LOGIC --}}
    @php
        if(isset($index)){
            $value = $content[$block['group']][$index][$field['name']] ?? null;
        } else {
            $value = $content[$block['group']][$field['name']] ?? null;
        }

        // If value stored as array
        if(is_array($value)){
            $value = $value[0] ?? null;
        }

        // Generate correct image URL
        $imageUrl = null;

        if ($value instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            $imageUrl = $value->temporaryUrl();
        } elseif (is_string($value) && !empty($value)) {

            // If already full URL
            if (str_starts_with($value, 'http')) {
                $imageUrl = $value;
            } else {
                // If only path stored
                $imageUrl = asset('storage/' . $value);
            }
        }
    @endphp


    {{-- SHOW IMAGE --}}
    @if($imageUrl)
        <div class="mt-2">
            <img src="{{ $imageUrl }}"
                 width="100"
                 class="rounded border">
        </div>
    @endif

</div>