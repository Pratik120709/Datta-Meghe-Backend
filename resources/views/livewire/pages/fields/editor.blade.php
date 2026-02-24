@php
    /**
     * Livewire model path
     * Normal  : content.group.field
     * Repeat  : content.group.index.field
     */
    $modelPath = isset($index)
        ? "content.$group.$index.{$field['name']}"
        : "content.$group.{$field['name']}";

    /**
     * Unique editor ID
     */
    $editorId = 'editor_' . md5($modelPath);

    /**
     * Existing value (edit mode)
     */
    $value = data_get(
        isset($row) ? $row : ($content[$group] ?? []),
        $field['name']
    );
@endphp

<div class="mb-3" wire:ignore>

    @if (!empty($field['label']))
        <label class="form-label">{{ $field['label'] }}</label>
    @endif

    <div
        x-data
        x-init="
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
                        toolbar: 'undo redo | fontfamily fontsize | ' +
                            'bold italic underline | forecolor backcolor | ' +
                            'alignleft aligncenter alignright | ' +
                            'bullist numlist | link image | code',
                setup(editor) {
                    editor.on('change keyup', () => {
                        $wire.set('{{ $modelPath }}', editor.getContent())
                    })
                }
            });
        "
    >
        <textarea id="{{ $editorId }}">
            {!! $value !!}
        </textarea>
    </div>

</div>
