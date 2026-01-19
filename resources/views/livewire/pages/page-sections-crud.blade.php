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
        <div
            class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"
            style="z-index:1040"
            wire:click="closeForm">
        </div>

        {{-- RIGHT DRAWER --}}
        <div
            class="position-fixed top-0 end-0 bg-white shadow"
            style="width:420px; height:100vh; z-index:1050">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <h5 class="mb-0">Add Section</h5>
                <button class="btn-close" wire:click="closeForm"></button>
            </div>

            {{-- BODY --}}
            <div class="p-3 overflow-auto" style="height: calc(100vh - 60px)">

                {{-- SECTION SELECT --}}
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
                                        @if ($field['type'] === 'text')
                                            <input type="text" class="form-control mb-2"
                                                wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"
                                                placeholder="{{ $field['label'] ?? '' }}" >
                                        @endif

                                        {{-- EDITOR (QUILL) --}}
                                        @if ($field['type'] === 'editor')
                                            <label class="form-label">{{ $field['label'] ?? '' }}</label>

                                            <div class="mb-3">
                                                <div id="editor-{{ $block['group'] }}-{{ $index }}" style="height:150px;"></div>
                                                <!-- Hidden input to store editor content for form submission -->
                                                <input type="hidden" name="{{ $block['group'] }}[{{ $index }}][{{ $field['name'] }}]"
                                                    id="input-{{ $block['group'] }}-{{ $index }}">
                                            </div>
                                        @endif

                                        {{-- SELECT --}}
                                        @if ($field['type'] === 'select')
                                            <select class="form-control mb-2"
                                                wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                                <option value="">-- Select --</option>
                                                @foreach ($field['options'] ?? [] as $option)
                                                    <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                                                @endforeach
                                            </select>
                                        @endif

                                        {{-- IMAGE --}}
                                        @if ($field['type'] === 'image')
                                            <input type="file" class="form-control mb-2"
                                                wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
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

                            <button type="button"
                                class="btn btn-sm btn-outline-primary"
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
                                @if ($field['type'] === 'text')
                                    <input type="text" class="form-control mb-2"
                                        wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
                                        placeholder="{{ $field['label'] ?? '' }}">
                                @endif

                                {{-- EDITOR (QUILL) --}}
                                @if ($field['type'] === 'editor')
                                    <label class="form-label">{{ $field['label'] ?? '' }}</label>

                                    <div
                                        x-data="quillEditor(@entangle('content.' . $block['group'] . '.0.' . $field['name']))"
                                        x-init="initOnce()"
                                        wire:ignore
                                        class="mb-3"
                                    >
                                        <div x-ref="editor" style="height:150px;"></div>
                                        <!-- Hidden input for form submission -->
                                        <input type="hidden"
                                            wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
                                            x-model="model">
                                    </div>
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

                                {{-- IMAGE --}}
                                @if ($field['type'] === 'image')
                                    <input type="file" class="form-control mb-2"
                                        wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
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

{{-- ================= QUILL EDITOR ALPINE JS ================= --}}
<script>
document.addEventListener('alpine:init', () => {
    Alpine.data('quillEditor', (model) => ({
        quill: null,
        initialized: false,
        model: model, // bind Livewire property

        initOnce() {
            if (this.initialized) return;
            this.initialized = true;

            this.quill = new Quill(this.$refs.editor, {
                theme: 'snow',
                placeholder: 'Enter content...',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['link'],
                        ['clean']
                    ]
                }
            });

            // Livewire → Quill
            this.$watch('model', value => {
                if (this.quill && value !== this.quill.root.innerHTML) {
                    console.log(value);

                    this.quill.root.innerHTML = value || '';
                }
            });

            // Quill → Livewire + hidden input
            this.quill.on('text-change', () => {
                this.model = this.quill.root.innerHTML;
            });
        }
    }));
});
</script>
