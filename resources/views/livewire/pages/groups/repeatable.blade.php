<div class="mb-4">

    {{-- SECTION TITLE --}}
    <h5 class="fw-bold mb-3">
        {{ $block['label'] ?? ucwords(str_replace('_', ' ', $block['group'])) }}
    </h5>

    @php
        // Use data_get so dot notation bhi work kare
        $rows = data_get($content, $block['group'], []);
        $rows = is_array($rows) ? $rows : [];
        if(empty($rows)){
            $rows = [[]];
        }
    @endphp

    @foreach ($rows as $index => $row)

        <div class="border rounded p-3 mb-3 bg-light">

            {{-- ITEM HEADER --}}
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


            {{-- LOOP FIELDS --}}
            @foreach ($block['fields'] as $field)

                {{-- ================= NESTED GROUP ================= --}}
                @if (($field['type'] ?? '') === 'group')

                    @include('livewire.pages.groups.repeatable', [
                        'block' => array_merge($field, [
                            // Deep path for proper binding
                            'group' => $block['group'] . '.' . $index . '.' . $field['name'],
                        ]),
                        'content' => $content,
                    ])


                {{-- ================= NORMAL FIELD ================= --}}
                @elseif(View::exists('livewire.pages.fields.' . $field['type']))

                    @include('livewire.pages.fields.' . $field['type'], [
                        'block' => $block,
                        'field' => $field,
                        'content' => $content,
                        'index' => $index,
                    ])

                @else
                    <div class="text-danger">
                        Invalid field type: {{ $field['type'] }}
                    </div>
                @endif

            @endforeach

        </div>

    @endforeach


    {{-- ADD BUTTON --}}
    <button type="button"
        class="btn btn-sm btn-primary"
        wire:click="addRepeatableItem('{{ $block['group'] }}')">
        + Add Item
    </button>

</div>