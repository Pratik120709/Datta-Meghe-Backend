<div class="mb-4">

    <h5 class="fw-bold mb-3">
        {{ $block['label'] ?? ucwords(str_replace('_',' ', $block['group'])) }}
    </h5>

    @php
        $rows = $content[$block['group']] ?? [[]];
    @endphp

    @foreach ($rows as $index => $row)
        <div class="border rounded p-3 mb-3 bg-light">

            <div class="d-flex justify-content-between mb-2">
                <strong>Item {{ $index + 1 }}</strong>

                @if (count($rows) > 1)
                    <button type="button"
                        class="btn btn-sm btn-danger"
                        wire:click="removeRepeatableItem('{{ $block['group'] }}', {{ $index }})">
                        ✕
                    </button>
                @endif
            </div>

            @foreach ($block['fields'] as $field)
                @includeIf(
                    'livewire.pages.fields.' . $field['type'],
                    [
                        'field' => $field,
                        'group' => $block['group'],
                        'index' => $index,
                        'row' => $row
                    ]
                )
            @endforeach

        </div>
    @endforeach

    <button type="button"
        class="btn btn-outline-success btn-sm"
        wire:click="addRepeatableItem('{{ $block['group'] }}')">
        + Add {{ ucwords(str_replace('_',' ', $block['group'])) }}
    </button>

</div>
