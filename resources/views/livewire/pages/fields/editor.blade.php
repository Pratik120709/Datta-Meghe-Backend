{{-- @php
    // Group name from block
    $groupName = $block['group'] ?? null;

    // Livewire model path
    $modelPath = isset($index)
        ? "content.$groupName.$index.{$field['name']}"
        : "content.$groupName.{$field['name']}";

    // Unique editor ID
    $editorId = 'editor_' . md5($modelPath);

    // Current value from Livewire state
    $value = data_get($this, $modelPath);
@endphp
<div class="mb-3" wire:ignore>

     @if (!empty($field['label']))
        <label class="form-label">{{ $field['label'] }}</label>
    @endif

    <div x-data x-init="tinymce.init({
        selector: '#{{ $editorId }}',
        height: 300,
        menubar: true,
        license_key: 'gpl',
        plugins: [
            'advlist autolink lists link image charmap',
            'preview anchor searchreplace visualblocks',
            'code fullscreen insertdatetime table help wordcount'
        ],
        toolbar: 'undo redo | fontfamily fontsize | ' +
            'bold italic underline | forecolor backcolor | ' +
            'alignleft aligncenter alignright | ' +
            'bullist numlist | link image | code',
        setup(editor) {
            editor.on('change keyup', () => {
                $wire.set('{{ $modelPath }}', editor.getContent())
            })
        }
    });">
        <textarea id="{{ $editorId }}">
            {!! $value !!}
        </textarea>
    </div>

</div> --}}


@php
    $groupName = $block['group'] ?? null;

    $modelPath = isset($index) ? "content.$groupName.$index.{$field['name']}" : "content.$groupName.{$field['name']}";

    $editorId = 'editor_' . md5($modelPath);

    $value = data_get($this, $modelPath);
@endphp

<div class="mb-3" wire:ignore>

    @if (!empty($field['label']))
        <label class="form-label">{{ $field['label'] }}</label>
    @endif

    <div x-data x-init="setTimeout(() => {
    
        if (tinymce.get('{{ $editorId }}')) {
            tinymce.get('{{ $editorId }}').remove();
        }
    
        tinymce.init({
            selector: '#{{ $editorId }}',
            height: 300,
            menubar: true,
            license_key: 'gpl',
            plugins: [
                'advlist autolink lists link image charmap',
                'preview anchor searchreplace visualblocks',
                'code fullscreen insertdatetime table help wordcount'
            ],
            toolbar: 'undo redo | bold italic underline | alignleft aligncenter alignright | bullist numlist | link image | code | fontfamily fontsize | forecolor backcolor',
            setup(editor) {
    
                editor.on('init', function() {
                    editor.setContent(@js($value ?? ''));
                });
    
                editor.on('change keyup', function() {
                    $wire.set('{{ $modelPath }}', editor.getContent());
                });
    
            }
        });
    
    }, 100);">

        <textarea id="{{ $editorId }}"></textarea>

    </div>

</div>
