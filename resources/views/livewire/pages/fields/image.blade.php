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


    {{-- IMAGE PREVIEW LOGIC (DOT SAFE) --}}
    @php
        // Build full path using dot notation
        if(isset($index)){
            $path = 'content.' . $block['group'] . '.' . $index . '.' . $field['name'];
        } else {
            $path = 'content.' . $block['group'] . '.' . $field['name'];
        }

        // Use data_get (IMPORTANT)
        $value = data_get($this, $path);

        if(is_array($value)){
            $value = $value[0] ?? null;
        }

        $imageUrl = null;

        if ($value instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            $imageUrl = $value->temporaryUrl();
        } elseif (is_string($value) && !empty($value)) {

            if (str_starts_with($value, 'http')) {
                $imageUrl = $value;
            } else {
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