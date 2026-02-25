<div class="border p-3 mt-3 bg-white">

    <h6 class="fw-bold">
        {{ $block['label'] }}
    </h6>

    @php
        $rows = data_get($content, $block['group'], []);
        $rows = is_array($rows) ? $rows : [];
    @endphp

    @foreach ($rows as $index => $row)

        <div class="mb-3 p-2 border rounded"
             wire:key="{{ $block['group'] }}-{{ $index }}">

            @foreach ($block['fields'] as $field)

                @include('livewire.pages.fields.' . $field['type'], [
                    'block' => $block,
                    'field' => $field,
                    'content' => $content,
                    'index' => $index,
                ])

            @endforeach

            <button type="button"
                class="btn btn-sm btn-danger mt-2"
                wire:click="removeRepeatableItem('{{ $block['group'] }}', {{ $index }})">
                Remove
            </button>

        </div>

    @endforeach

    <button type="button"
        class="btn btn-sm btn-primary"
        wire:click="addRepeatableItem('{{ $block['group'] }}')">
        + Add Item
    </button>

</div>