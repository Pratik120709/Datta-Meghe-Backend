@foreach ($fields as $field)
    {{-- ================= GROUP ================= --}}
    @if ($field['type'] === 'group')
        <div class="border rounded p-3 mb-3">
            <h6 class="mb-2">{{ $field['label'] }}</h6>

            @include('livewire.micro-pages.partials.render-fields', [
                'fields' => $field['fields'],
                'model' => $model . '.' . $field['name'],
            ])
        </div>
    @endif


    {{-- ================= REPEATABLE ================= --}}
    @if ($field['type'] === 'repeatable')
        <div class="border rounded p-3 mb-3">
            <label class="fw-bold">{{ $field['label'] }}</label>

            @foreach (data_get($content, $model, [[]]) as $i => $row)
                <div class="border p-2 mb-2 bg-light">

                    @include('livewire.micro-pages.partials.render-fields', [
                        'fields' => $field['fields'],
                        'model' => $model . '.' . $i,
                    ])

                    <button class="btn btn-sm btn-outline-danger"
                        wire:click="removeNested('{{ $model }}', {{ $i }})">
                        Remove
                    </button>

                </div>
            @endforeach

            <button class="btn btn-sm btn-outline-primary" wire:click="addNested('{{ $model }}')">
                + Add {{ $field['label'] }}
            </button>
        </div>
    @endif


    {{-- ================= TEXT ================= --}}
    @if ($field['type'] === 'text')
        <input type="text" class="form-control mb-2" placeholder="{{ $field['label'] }}"
            wire:model.defer="content.{{ $model }}.{{ $field['name'] }}">
    @endif


    {{-- ================= EMAIL ================= --}}
    @if ($field['type'] === 'email')
        <input type="email" class="form-control mb-2" placeholder="{{ $field['label'] }}"
            wire:model.defer="content.{{ $model }}.{{ $field['name'] }}">
    @endif


    {{-- ================= TEXTAREA ================= --}}
    {{-- @if ($field['type'] === 'textarea')
        <textarea class="form-control mb-2"
            placeholder="{{ $field['label'] }}"
            wire:model.defer="content.{{ $model }}.{{ $field['name'] }}"></textarea>
    @endif --}}
    @if ($field['type'] === 'textarea')
        @php
            $editorId = 'ck_' . uniqid();
        @endphp

        <div wire:ignore x-data x-init="setTimeout(() => {
            if (window.CKEDITOR && !CKEDITOR.instances['{{ $editorId }}']) {
                CKEDITOR.replace('{{ $editorId }}', { height: 250 });
            }
        }, 500)">
            <textarea id="{{ $editorId }}">
        {{ data_get($content, $model . '.' . $field['name']) }}
    </textarea>
        </div>

        
    @endif










    {{-- ================= IMAGE ================= --}}
    @if ($field['type'] === 'image')
        {{-- <input type="file" class="form-control mb-2"
            wire:model="content.{{ $model }}.{{ $field['name'] }}"> --}}
        <input type="file" class="form-control mb-2" wire:key="img-{{ $model }}-{{ $field['name'] }}"
            wire:model="content.{{ $model }}.{{ $field['name'] }}">
    @endif
@endforeach
