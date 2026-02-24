<div class="mb-3">

    {{-- ================= LABEL ================= --}}
    @if (!empty($field['label']))
        <label class="form-label">
            {{ $field['label'] }}
        </label>
    @endif


    {{-- ================= FILE INPUT ================= --}}
    @if(isset($index))
        <input type="file"
               class="form-control"
               wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
    @else
        <input type="file"
               class="form-control"
               wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
    @endif


    {{-- ================= IMAGE PREVIEW ================= --}}
    @php

        /*
        |--------------------------------------------------------------------------
        | Build dot-safe path (nested repeatable compatible)
        |--------------------------------------------------------------------------
        */

        if(isset($index)){
            $path = 'content.' . $block['group'] . '.' . $index . '.' . $field['name'];
        } else {
            $path = 'content.' . $block['group'] . '.' . $field['name'];
        }

        // IMPORTANT: Always use data_get
        $value = data_get($this, $path);

        /*
        |--------------------------------------------------------------------------
        | Normalize value (handles array / empty / broken structure)
        |--------------------------------------------------------------------------
        */

        if(is_array($value)){

            // Remove empty arrays like [[],[],[]]
            $value = collect($value)
                        ->filter(fn($v) => !empty($v))
                        ->first();
        }

        $imageUrl = null;

        /*
        |--------------------------------------------------------------------------
        | 1️⃣ Temporary uploaded image
        |--------------------------------------------------------------------------
        */

        if ($value instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile) {
            $imageUrl = $value->temporaryUrl();
        }

        /*
        |--------------------------------------------------------------------------
        | 2️⃣ Stored image (string)
        |--------------------------------------------------------------------------
        */
        elseif (is_string($value) && trim($value) !== '') {

            // If already full URL
            if (filter_var($value, FILTER_VALIDATE_URL)) {
                $imageUrl = $value;
            }

            else {

                $cleanValue = ltrim($value, '/');

                // Prevent double storage/storage
                if (str_contains($cleanValue, 'storage/')) {
                    $imageUrl = asset($cleanValue);
                } else {
                    $imageUrl = asset('storage/' . $cleanValue);
                }
            }
        }

    @endphp


    {{-- ================= SHOW IMAGE ================= --}}
    @if(!empty($imageUrl))
        <div class="mt-2">
            <img src="{{ $imageUrl }}"
                 width="120"
                 class="rounded border shadow-sm">
        </div>
    @endif

</div>