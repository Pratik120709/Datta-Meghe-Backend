<div>

    {{-- ================= PAGE HEADER ================= --}}
    <div class="card mt-3">
        <div class="card-body">
            <h4>
                Manage Sections for:
                <span class="text-primary">{{ $page_name }}</span>
            </h4>
        </div>
    </div>

    {{-- ================= SUCCESS MESSAGE ================= --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ================= ACTION BUTTONS ================= --}}
    <button wire:click="openForm" class="btn btn-primary mb-3">
        Add Section
    </button>

    @if (auth()->user()->role === 'super_admin')
        <a href="{{ route('super.pages') }}" class="btn btn-primary mb-3">
            Pages
        </a>
    @elseif(auth()->user()->role === 'admin')
        <a href="{{ route('admin.pages') }}" class="btn btn-primary mb-3">
            Pages
        </a>
    @endif

    {{-- ================= SECTIONS LIST ================= --}}
    <livewire:pages.partials.sections-list :page="$page_id" />

    {{-- ================= DRAWER ================= --}}
    @if ($showForm)

        {{-- OVERLAY --}}
        <div class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50" style="z-index:1040"
            wire:click="closeForm">
        </div>

        {{-- RIGHT DRAWER --}}
        <div class="position-fixed top-0 end-0 bg-white shadow" style="width:800px; height:100vh; z-index:1050">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <h5 class="mb-0">Add Section</h5>
                <button class="btn-close" wire:click="closeForm"></button>
            </div>

            {{-- BODY --}}
            <div class="p-3 overflow-auto" style="height: calc(100vh - 60px)">

                <div class="mb-3">
                    <label class="form-label">Section Type</label>

                    <div class="btn-group w-100"> 
                        <button type="button"
                            class="btn {{ $sectionSource === 'page' ? 'btn-primary' : 'btn-outline-primary' }}"
                            wire:click="$set('sectionSource','page')">
                            Institute Sections
                        </button>

                        <button type="button"
                            class="btn {{ $sectionSource === 'non' ? 'btn-primary' : 'btn-outline-primary' }}"
                            wire:click="$set('sectionSource','non')">
                            Non-Institute Sections
                        </button>
                    </div>
                </div> 


                <div class="mb-3">
                    <label class="form-label">Select Section</label>
                    <select wire:model="section_key" wire:change="loadSection" class="form-control">
                        <option value="">-- Select Section --</option>
                        @foreach ($this->sections as $section)
                            <option value="{{ $section->section_key }}">
                                {{ $section->section_name }}
                            </option>
                        @endforeach
                    </select>
                </div>


                {{-- ================= DYNAMIC FORM ================= --}}
                @if (is_array($schema) && count($schema))

                    @foreach ($schema as $block)
                        @php
                            $group = $block['group'];
                        @endphp

                        @if (!isset($block['group'], $block['fields']))
                            @continue
                        @endif

                        <h5 class="mt-4">{{ ucfirst($block['group']) }}</h5>

                        {{-- ================= REPEATABLE GROUP ================= --}}
                        @if (!empty($block['repeatable']))
                            @php
                                $rows = $content[$block['group']] ?? [[]];
                            @endphp

                            @foreach ($rows as $index => $row)
                                <div class="border p-3 mb-3 rounded">

                                    <strong>Item {{ $index + 1 }}</strong>
                                    {{-- DELETE BUTTON --}}
                                    @if (count($rows) > 1)
                                        <button type="button" class="btn btn-sm float-end"
                                            wire:click="removeRepeatableItem('{{ $block['group'] }}', {{ $index }})">
                                            ✕
                                        </button>
                                    @endif


                                    @foreach ($block['fields'] as $field)
                                        @if (!isset($field['type'], $field['name']))
                                            @continue
                                        @endif

                                        {{-- TEXT --}}
                                        {{-- @if ($field['type'] === 'text')
                                            <input type="text" class="form-control mb-2"
                                                wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"
                                                placeholder="{{ $field['label'] ?? '' }}">
                                        @endif --}}
                                        @if ($field['type'] === 'text')
                                            @include('pages.fields.text', [
                                                'field' => $field,
                                                'group' => $block['group'],
                                                'index' => $index
                                            ])
                                        @endif


                                        {{-- EDITOR (TinyMCE) --}}
                                        @if ($field['type'] === 'editor')
                                            @php
                                                $editorId =
                                                    'editor_' . $block['group'] . '_' . $index . '_' . $field['name'];
                                            @endphp

                                            <label class="form-label">{{ $field['label'] ?? '' }}</label>

                                            <div wire:ignore x-data x-init="tinymce.init({
                                                selector: '#{{ $editorId }}',
                                                height: 300,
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
                                                            'content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}',
                                                            editor.getContent()
                                                        );
                                                    });
                                                }
                                            });">
                                                <textarea id="{{ $editorId }}"
                                                    wire:model.defer="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                                    {{ data_get($content, $block['group'] . '.' . $index . '.' . $field['name']) }}
                                                </textarea>

                                            </div>
                                        @endif


                                        {{-- QUILL TEXTAREA --}}
                                        @if ($field['type'] === 'textarea')
                                            <input type="textarea" class="form-control mb-2"
                                                wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"
                                                placeholder="{{ $field['label'] ?? '' }}">
                                        @endif


                                        {{-- SELECT --}}
                                        @if ($field['type'] === 'select')
                                            <select class="form-control mb-2"
                                                wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                                <option value="">-- Select --</option>
                                                @foreach ($field['options'] ?? [] as $option)
                                                    <option value="{{ $option }}">{{ ucfirst($option) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endif

                                        {{-- IMAGE --}}
                                        @if ($field['type'] === 'image')
                                            {{-- IMAGE PREVIEW --}}
                                            @if (isset($row[$field['name']]))
                                                {{-- NEW UPLOAD --}}
                                                @if ($row[$field['name']] instanceof \Livewire\TemporaryUploadedFile)
                                                    <img src="{{ $row[$field['name']]->temporaryUrl() }}"
                                                        width="100" class="mb-2">

                                                    {{-- EXISTING IMAGE --}}
                                                @elseif (is_string($row[$field['name']]))
                                                    <img src="{{ asset('storage/' . $row[$field['name']]) }}"
                                                        width="100" class="mb-2">
                                                @endif
                                            @endif

                                            {{-- FILE INPUT --}}
                                            <input type="file"
                                                wire:model.defer="content.{{ $group }}.{{ $index }}.{{ $field['name'] }}"
                                                accept="image/*">
                                        @endif
                                        {{-- SELECT --}}
                                        @if ($field['type'] === 'select')
                                            <select class="form-control mb-2"
                                                wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">

                                                <option value="">-- Select --</option>

                                                @if (!empty($field['source']))
                                                    @foreach ($this->getSelectOptions($field['source']) as $value => $label)
                                                        <option value="{{ $value }}">{{ $label }}</option>
                                                    @endforeach
                                                @else
                                                    @foreach ($field['options'] ?? [] as $option)
                                                        <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        @endif

                                        {{-- COLOR PICKER --}}
                                        @if ($field['type'] === 'color')
                                            <div class="mb-2">
                                                <label class="form-label">{{ $field['label'] ?? '' }}</label>
                                                <input type="color" class="form-control form-control-color"
                                                    wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                            </div>
                                        @endif

                                        {{-- CHECKBOX --}}
                                        @if ($field['type'] === 'checkbox')
                                            <div class="form-check mb-2">
                                                <input type="checkbox" class="form-check-input"
                                                    wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"
                                                    value="1">
                                                <label class="form-check-label">
                                                    {{ $field['label'] ?? ucfirst($field['name']) }}
                                                </label>
                                            </div>
                                        @endif

                                        {{-- NESTED REPEATABLE GROUP (items) --}}
                                        @if ($field['type'] === 'group')
                                            <div class="border p-3 mt-3 bg-light rounded">
                                                <strong>{{ $field['label'] ?? ucfirst($field['name']) }}</strong>

                                                @php
                                                    $nestedName = $field['name'];
                                                    $nestedRows = $row[$nestedName] ?? [[]];
                                                @endphp

                                                @foreach ($nestedRows as $nIndex => $nestedRow)
                                                    <div class="border p-2 mt-2 rounded bg-white">

                                                        <small class="text-muted">Item {{ $nIndex + 1 }}</small>

                                                        {{-- REMOVE BUTTON --}}
                                                        @if (count($nestedRows) > 1)
                                                            <button type="button" class="btn btn-sm float-end"
                                                                wire:click="removeNestedItem('{{ $block['group'] }}', {{ $index }}, '{{ $nestedName }}', {{ $nIndex }})">
                                                                ✕
                                                            </button>
                                                        @endif

                                                        @foreach ($field['fields'] as $subField)
                                                            {{-- TEXT --}}
                                                            @if ($subField['type'] === 'text')
                                                                <input type="text" class="form-control mb-2"
                                                                    placeholder="{{ $subField['label'] ?? '' }}"
                                                                    wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $nestedName }}.{{ $nIndex }}.{{ $subField['name'] }}">
                                                            @endif

                                                            {{-- TEXTAREA --}}
                                                            @if ($subField['type'] === 'textarea')
                                                                <textarea class="form-control mb-2" placeholder="{{ $subField['label'] ?? '' }}"
                                                                    wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $nestedName }}.{{ $nIndex }}.{{ $subField['name'] }}"></textarea>
                                                            @endif

                                                            {{-- IMAGE --}}
                                                            @if ($subField['type'] === 'image')
                                                                {{-- IMAGE PREVIEW --}}
                                                                @if (isset($nestedRow[$subField['name']]))
                                                                    @if ($nestedRow[$subField['name']] instanceof \Livewire\TemporaryUploadedFile)
                                                                        <img src="{{ $nestedRow[$subField['name']]->temporaryUrl() }}"
                                                                            width="80" class="mb-2 d-block">
                                                                    @elseif (is_string($nestedRow[$subField['name']]))
                                                                        <img src="{{ asset('storage/' . $nestedRow[$subField['name']]) }}"
                                                                            width="80" class="mb-2 d-block">
                                                                    @endif
                                                                @endif

                                                                {{-- FILE INPUT --}}
                                                                <input type="file"
                                                                    wire:model.defer="content.{{ $block['group'] }}.{{ $index }}.{{ $nestedName }}.{{ $nIndex }}.{{ $subField['name'] }}"
                                                                    accept="image/*">
                                                            @endif

                                                            @if ($subField['type'] === 'select')
                                                                <select class="form-control mb-2"
                                                                    wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $nestedName }}.{{ $nIndex }}.{{ $subField['name'] }}">

                                                                    <option value="">-- Select --</option>

                                                                    @if (!empty($subField['source']))
                                                                        @foreach ($this->getSelectOptions($subField['source']) as $value => $label)
                                                                            <option value="{{ $value }}">{{ $label }}</option>
                                                                        @endforeach
                                                                    @else
                                                                        @foreach ($subField['options'] ?? [] as $option)
                                                                            <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                                                                        @endforeach
                                                                    @endif
                                                                </select>
                                                            @endif

                                                        @endforeach




                                                    </div>
                                                @endforeach

                                                <button type="button" class="btn btn-sm btn-outline-success mt-2"
                                                    wire:click="addNestedItem('{{ $block['group'] }}', {{ $index }}, '{{ $nestedName }}')">
                                                    + Add {{ $field['label'] ?? 'Item' }}
                                                </button>
                                            </div>
                                        @endif

                                        {{-- date --}}
                                        @if ($field['type'] === 'date')
                                            <input type="date" class="form-control mb-2"
                                                wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                        @endif

                                        {{-- FILE / PDF --}}
                                        @if ($field['type'] === 'file')
                                            <div class="mb-2">
                                                <label class="form-label">{{ $field['label'] }}</label>
                                                <input type="file" class="form-control"
                                                    wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                            </div>
                                        @endif
                                    @endforeach

                                </div>
                            @endforeach

                            <button type="button" class="btn btn-sm btn-outline-primary"
                                wire:click="addRepeatableItem('{{ $block['group'] }}')">
                                + Add {{ ucfirst($block['group']) }}
                            </button>

                            {{-- ================= NORMAL GROUP ================= --}}
                        @else
                            @foreach ($block['fields'] as $field)
                                @if (!isset($field['type'], $field['name']))
                                    @continue
                                @endif

                                {{-- TEXT --}}
                                {{-- @if ($field['type'] === 'text')
                                    <input type="text" class="form-control mb-2"
                                        wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
                                        placeholder="{{ $field['label'] ?? '' }}">
                                @endif --}}
                                @if ($field['type'] === 'text')
                                    @include('pages.fields.text', [
                                        'field' => $field,
                                        'group' => $block['group']
                                    ])
                                @endif


                                {{-- EDITOR (TinyMCE) --}}
                                @if ($field['type'] === 'editor')
                                    @php
                                        $editorId = 'editor_' . $block['group'] . '_' . $field['name'];
                                    @endphp

                                    <label class="form-label">{{ $field['label'] ?? '' }}</label>

                                    <div wire:ignore x-data x-init="tinymce.init({
                                        selector: '#{{ $editorId }}',
                                        height: 300,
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
                                                    'content.{{ $block['group'] }}.{{ $field['name'] }}',
                                                    editor.getContent()
                                                );
                                            });
                                        }
                                    });">
                                        <textarea id="{{ $editorId }}"
                                            wire:model.defer="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                            {{ data_get($content, $block['group'] . '.' . $index . '.' . $field['name']) }}
                                        </textarea>

                                    </div>
                                @endif

                                {{-- QUILL TEXTAREA --}}
                                @if ($field['type'] === 'textarea')
                                    <input type="textarea" class="form-control mb-2"
                                        wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
                                        placeholder="{{ $field['label'] ?? '' }}">
                                @endif

                                {{-- SELECT --}}
                                @if ($field['type'] === 'select')
                                    <select class="form-control mb-2"
                                        wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
                                        <option value="">-- Select --</option>
                                        @foreach ($field['options'] ?? [] as $option)
                                            <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                                        @endforeach
                                    </select>
                                @endif

                                @if ($field['type'] === 'image')
                                    @php
                                        $img = $content[$group][$field['name']] ?? null;

                                        if (is_array($img)) {
                                            $img = $img[0] ?? null;
                                        }
                                    @endphp

                                    {{-- IMAGE PREVIEW --}}
                                    @if ($img)
                                        <div class="mb-2 position-relative">

                                            @if ($img instanceof \Livewire\TemporaryUploadedFile)
                                                <img src="{{ $img->temporaryUrl() }}" width="120"
                                                    class="d-block mb-1">
                                            @elseif (is_string($img))
                                                <img src="{{ asset('storage/' . $img) }}" width="120"
                                                    class="d-block mb-1">
                                            @endif

                                            {{-- 🔴 REMOVE IMAGE BUTTON --}}
                                            <button type="button" class="btn btn-sm btn-danger"
                                                wire:click="removeImage('{{ $group }}', '{{ $field['name'] }}')">
                                                Remove Image
                                            </button>

                                        </div>
                                    @endif

                                    {{-- FILE INPUT --}}
                                    {{-- <input type="file"
                                        wire:model.defer="content.{{ $group }}.{{ $field['name'] }}"
                                        accept="image/*"> --}}

                                    <input type="file"
                                        wire:model.defer="content.{{ $group }}.{{ $field['name'] }}"
                                        wire:key="image-input-{{ $group }}-{{ $field['name'] }}-{{ $imageInputKey }}"
                                        accept="image/*">
                                @endif







                                {{-- COLOR PICKER --}}
                                @if ($field['type'] === 'color')
                                    <div class="mb-2">
                                        <label class="form-label">{{ $field['label'] ?? '' }}</label>
                                        <input type="color" class="form-control form-control-color"
                                            wire:model="content.{{ $block['group'] }}.0.{{ $field['name'] }}">
                                    </div>
                                @endif

                                {{-- CHECKBOX --}}
                                @if ($field['type'] === 'checkbox')
                                    <div class="form-check mb-2">
                                        <input type="checkbox" class="form-check-input"
                                            wire:model="content.{{ $block['group'] }}.0.{{ $field['name'] }}"
                                            value="1">
                                        <label class="form-check-label">
                                            {{ $field['label'] ?? ucfirst($field['name']) }}
                                        </label>
                                    </div>
                                @endif

                                {{-- dates --}}
                                @if ($field['type'] === 'date')
                                    <input type="date" class="form-control mb-2"
                                        wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
                                @endif

                                {{-- pdf files --}}
                                @if ($field['type'] === 'file')
                                    <div class="mb-2">
                                        <label class="form-label">{{ $field['label'] }}</label>
                                        <input type="file" class="form-control"
                                            wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
                                    </div>
                                @endif

                                @if($field['type'] === 'select')
                                    <select wire:model="content.{{ $group }}.{{ $index }}.{{ $field['name'] }}">
                                        <option value="">Select Page</option>

                                        @foreach($this->getSelectOptions($field['source']) as $value => $label)
                                            <option value="{{ $value }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                @endif

                                @if ($field['type'] === 'select')
                                    <select class="form-control mb-2"
                                        wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">

                                        <option value="">-- Select --</option>

                                        @if (!empty($field['source']))
                                            @foreach ($this->getSelectOptions($field['source']) as $value => $label)
                                                <option value="{{ $value }}">{{ $label }}</option>
                                            @endforeach
                                        @else
                                            @foreach ($field['options'] ?? [] as $option)
                                                <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                @endif


                            @endforeach
                        @endif
                    @endforeach

                @endif

                {{-- SAVE BUTTON --}}
                @if ($section_key)
                    <button wire:click="saveSection" class="btn btn-success w-100 mt-3">
                        Save Section
                    </button>
                @endif

            </div>
        </div>
    @endif

</div>



{{-- Save data --}}
<script>
    document.addEventListener('trix-change', function(event) {
        let path = event.target.getAttribute('data-path');

        if (path) {
            @this.set(path, event.target.innerHTML);
        }
    });
</script>

<script>
    document.addEventListener("trix-initialize", function(event) {
        let editor = event.target;
        let inputId = editor.getAttribute("input");
        let hiddenInput = document.getElementById(inputId);

        if (hiddenInput && hiddenInput.value) {
            editor.editor.loadHTML(hiddenInput.value);
        }
    });
</script>

<script>
    document.addEventListener('livewire:init', () => {

        Livewire.on('reinit-tinymce', () => {

            // Destroy old editors
            tinymce.remove();

            // Re-init after DOM update
            setTimeout(() => {
                document.querySelectorAll('textarea[id^="editor_"]').forEach((el) => {

                    tinymce.init({
                        selector: '#' + el.id,
                        height: 300,
                        license_key: 'gpl',
                        menubar: true,
                        plugins: [
                            'advlist autolink lists link image charmap',
                            'preview anchor searchreplace visualblocks',
                            'code fullscreen insertdatetime table help wordcount'
                        ],
                        toolbar: 'undo redo | fontfamily fontsize | ' +
                            'bold italic underline | forecolor backcolor | ' +
                            'alignleft aligncenter alignright | ' +
                            'bullist numlist | link image | code',
                        setup: function(editor) {
                            editor.on('change keyup', function() {
                                @this.set(
                                    el.getAttribute(
                                        'wire:model'),
                                    editor.getContent()
                                );
                            });
                        }
                    });

                });
            }, 300);
        });

    });
</script>
