<div class="mb-4">

    <h5 class="fw-bold mb-3">
        {{ $block['label'] ?? ucwords(str_replace('_', ' ', $block['group'])) }}
    </h5>

    @php
        $rows = $content[$block['group']] ?? [[]];
    @endphp

    @foreach ($rows as $index => $row)
        <div class="border rounded p-3 mb-3 bg-light">

            <div class="d-flex justify-content-between mb-2">
                <strong>Item {{ $index + 1 }}</strong>

                @if (count($rows) > 1)
                    <button type="button" class="btn btn-sm btn-danger"
                        wire:click="removeRepeatableItem('{{ $block['group'] }}', {{ $index }})">
                        ✕
                    </button>
                @endif
            </div>

            @foreach ($block['fields'] as $field)
                @if (View::exists('livewire.pages.fields.' . $field['type']))
                    @include('livewire.pages.fields.' . $field['type'], [
                        'block' => $block,
                        'field' => $field,
                        'content' => $content,
                        'index' => $index,
                    ])
                @else
                    {{-- <div class="text-danger">
                        Invalid field type: {{ $field['type'] }}
                    </div> --}}
                @endif
            @endforeach

        </div>
    @endforeach

    <button type="button" class="btn btn-sm btn-primary" wire:click="addRepeatableItem('{{ $block['group'] }}')">
        + Add Item
    </button>

</div>
