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
            $editorId = 'editor_' . uniqid();
        @endphp

        <div wire:ignore x-data x-init="tinymce.init({
            selector: '#{{ $editorId }}',
            height: 350,
        
            /* 🔑 GPL license (NO API KEY REQUIRED) */
            license_key: 'gpl',
        
            menubar: true,
            plugins: [
                'advlist autolink lists link image charmap',
                'preview anchor searchreplace visualblocks',
                'code fullscreen insertdatetime table help wordcount'
            ],
            toolbar: 'undo redo | fontfamily fontsize | ' +
                'bold italic underline strikethrough | ' +
                'forecolor backcolor | alignleft aligncenter alignright alignjustify | ' +
                'bullist numlist outdent indent | table | link image | code',
        
            setup: function(editor) {
                editor.on('change keyup', function() {
                    $wire.set(
                        'content.{{ $model }}.{{ $field['name'] }}',
                        editor.getContent()
                    );
                });
            }
        });">
            <textarea id="{{ $editorId }}">
        {{ data_get($content, $model . '.' . $field['name']) }}
    </textarea>
        </div>
    @endif

    {{-- @if ($field['type'] === 'textarea')
        @php
            $editorId = 'ck_' . uniqid();
        @endphp --}}
        {{-- @php
        <div wire:ignore x-data x-init="let quill = new Quill('#{{ $editorId }}', {
            theme: 'snow',
            placeholder: 'Type here...',
            modules: {
                toolbar: [
                    [{ header: [1, 2, 3, false] }],
                    ['bold', 'italic', 'underline', 'strike'],
                    [{ color: [] }, { background: [] }],
                    [{ list: 'ordered' }, { list: 'bullet' }],
                    [{ align: [] }],
                    ['link', 'image'],
                    ['clean']
                ]
            }
        });
        
        quill.on('text-change', function() {
            $wire.set(
                'content.{{ $model }}.{{ $field['name'] }}',
                quill.root.innerHTML
            );
        });">
            <div id="{{ $editorId }}" style="height: 250px;">
                {!! data_get($content, $model . '.' . $field['name']) !!}
            </div>
        </div> --}}
    {{-- @endif --}}


    {{-- ================= IMAGE ================= --}}
    @if ($field['type'] === 'image')
        {{-- <input type="file" class="form-control mb-2"
            wire:model="content.{{ $model }}.{{ $field['name'] }}"> --}}
        <input type="file" class="form-control mb-2" wire:key="img-{{ $model }}-{{ $field['name'] }}"
            wire:model="content.{{ $model }}.{{ $field['name'] }}">
    @endif
@endforeach
