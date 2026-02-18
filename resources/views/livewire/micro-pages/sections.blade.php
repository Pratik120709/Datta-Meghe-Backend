<div>

    {{-- ================= ACTION BUTTONS ================= --}}
    <button wire:click="openForm" class="btn btn-primary mb-3">
        Add Section
    </button>
    {{-- SUCCESS --}}
    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ================= DRAWER ================= --}}
    @if ($showForm)

        {{-- OVERLAY --}}
        <div {{-- class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50" style="z-index:1040"
            wire:click="closeForm" --}} class="position-fixed top-0 end-0 bg-white shadow"
            style="width:800px; height:100vh; z-index:1050" wire:ignore.self>
        </div>

        {{-- RIGHT DRAWER --}}
        <div class="position-fixed top-0 end-0 bg-white shadow" style="width:800px; height:100vh; z-index:1050">

            {{-- HEADER --}}
           <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <h5 class="mb-0">Add Section</h5>
                <button class="btn-close" wire:click="closeForm"></button>
            </div>
            <div class="p-3 overflow-auto" style="height: calc(100vh - 60px)">

                {{-- body --}}
                <div class="mb-3">
                
                    <label class="form-label">Section Type</label>

                    <div class="btn-group w-100">
                        <button type="button"
                            class="btn {{ $sectionSource === 'mp' ? 'btn-primary' : 'btn-outline-primary' }}"
                            wire:click="$set('sectionSource','mp')">
                            Micro-page Section
                        </button>

                        <button type="button"
                            class="btn {{ $sectionSource === 'sub' ? 'btn-primary' : 'btn-outline-primary' }}"
                            wire:click="$set('sectionSource','sub')">
                            Programs Pages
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

 


                {{-- CONTENT FLOW --}}
                @if (is_array($schema) && count($schema))

                    @foreach ($schema as $block)
                        <hr>
                        <h5 class="mb-3">{{ ucfirst(str_replace('_', ' ', $block['group'])) }}</h5>

                        {{-- 🔥 TAB MENU SPECIAL CASE --}}
                        @if ($block['group'] === 'tabs')
                            @include('livewire.micro-pages.partials.tab-menu', [
                                'block' => $block,
                            ])
                            @continue
                        @endif

                        {{-- ================= REPEATABLE GROUP ================= --}}
                        @if (!empty($block['repeatable']))
                            @foreach ($content[$block['group']] ?? [[]] as $index => $row)
                                <div class="border rounded p-3 mb-3 bg-light">

                                    {{-- ================= FIELDS LOOP ================= --}}
                                    @foreach ($block['fields'] as $field)
                                        {{-- ===== TEXT ===== --}}
                                        @if ($field['type'] === 'text')
                                            <input type="text" class="form-control mb-2"
                                                placeholder="{{ $field['label'] ?? '' }}"
                                                wire:model.defer="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                        @endif


                                        {{-- ===== TEXTAREA ===== --}}
                                        @if ($field['type'] === 'textarea')
                                            <textarea class="form-control mb-2" placeholder="{{ $field['label'] ?? '' }}"
                                                wire:model.defer="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"></textarea>
                                        @endif


                                        {{-- ===== CONTENT FLOW (MUST BE INSIDE BOTH LOOPS) ===== --}}
                                        {{-- ================= CONTENT FLOW ================= --}}
                                        @if ($field['type'] === 'content_flow')
                                            @foreach ($row[$field['name']] ?? [[]] as $cfIndex => $cfRow)
                                                <div class="border rounded p-3 mb-3 bg-white">

                                                    {{-- BLOCK TYPE --}}
                                                    <select class="form-control mb-2"
                                                        wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}.{{ $cfIndex }}.type">
                                                        <option value="">-- Select Block Type --</option>
                                                        @foreach ($field['blocks'] as $b)
                                                            <option value="{{ $b['block_type'] }}">
                                                                {{ $b['label'] }}
                                                            </option>
                                                        @endforeach
                                                    </select>

                                                    @php
                                                        $selectedBlock = collect($field['blocks'])->firstWhere(
                                                            'block_type',
                                                            $cfRow['type'] ?? null,
                                                        );
                                                    @endphp

                                                    {{-- PAGE SELECT --}}
                                                    @if ($field['type'] === 'page_select')
                                                        <select class="form-control mb-2"
                                                            wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                                            <option value="">-- Select Page --</option>

                                                            @foreach ($pages as $page)
                                                                <option value="{{ $page->id }}">
                                                                    {{ $page->page_title }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                    @endif

                                                    {{-- BLOCK VALUE --}}
                                                    @if ($selectedBlock)
                                                        @include(
                                                            'livewire.micro-pages.partials.render-fields',
                                                            [
                                                                'fields' => $selectedBlock['fields'],
                                                                'model' =>
                                                                    $block['group'] .
                                                                    '.' .
                                                                    $index .
                                                                    '.' .
                                                                    $field['name'] .
                                                                    '.' .
                                                                    $cfIndex .
                                                                    '.value',
                                                            ]
                                                        )
                                                    @endif

                                                    <button class="btn btn-sm btn-outline-danger mt-2"
                                                        wire:click="removeContentFlow('{{ $block['group'] }}', {{ $index }}, '{{ $field['name'] }}', {{ $cfIndex }})">
                                                        Remove Block
                                                    </button>

                                                </div>
                                            @endforeach

                                            <button class="btn btn-sm btn-outline-primary"
                                                wire:click="addContentFlow('{{ $block['group'] }}', {{ $index }}, '{{ $field['name'] }}')">
                                                + Add Content Block
                                            </button>
                                        @endif
                                    @endforeach

                                    {{-- REMOVE SECTION --}}
                                    <button type="button" class="btn btn-sm btn-outline-danger"
                                        wire:click="removeRepeatableItem('{{ $block['group'] }}', {{ $index }})">
                                        Remove Section
                                    </button>

                                </div>
                            @endforeach

                            {{-- ADD SECTION --}}
                            <button type="button" class="btn btn-sm btn-outline-primary mb-4"
                                wire:click="addRepeatableItem('{{ $block['group'] }}')">
                                + Add {{ ucfirst(str_replace('_', ' ', $block['group'])) }}
                            </button>
                        @endif
                    @endforeach
                @endif

                @if ($schema)
                    {{-- <button class="btn btn-success mt-4 w-100" wire:click="save">
                        {{ $editId ? 'Update Micro Page' : 'Save Micro Page' }}
                    </button> --}}

                    @if ($editId)
                        <button class="btn btn-success w-100" wire:click="update">
                            Update Section
                        </button>
                    @else
                        <button class="btn btn-success w-100" wire:click="save">
                            Save Section
                        </button>
                    @endif

                @endif
            </div>
        </div>
    @endif



    <div>


        {{-- TABLE --}}
        <h4 class="mt-3">Page Sections</h4>

        @if ($pageSections && $pageSections->count())
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Section Key</th>
                        <th>Order</th>
                        <th>Status</th>
                        <th width="200">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pageSections as $index => $section)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $section->section_key }}</td>
                            <td>{{ $section->sort_order }}</td>
                            <td>
                                @if ($section->status)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                            <td>
                                 <button wire:click="edit({{ $section->ps_id }})"
                                    class="btn btn-icon btn-sm border shadow-sm me-1" data-bs-toggle="tooltip"
                                    title="Edit">
                                    <i class="mdi mdi-pencil-outline fs-14 text-primary"></i>
                                </button>


                                <button wire:click="delete({{ $section->ps_id }})" onclick="return confirm('Delete this section?')"
                                     class="btn btn-icon btn-sm border shadow-sm" data-bs-toggle="tooltip" title="Delete">
                                                                <i class="mdi mdi-delete fs-14 text-danger"></i>
                                                            
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p class="text-muted">No sections added yet.</p>
        @endif

    </div>

    <!-- CKEditor CDN -->



    {{-- <script>
        function initCKEditors() {

            if (typeof CKEDITOR === 'undefined') return;

            document.querySelectorAll('textarea.ck-editor').forEach(el => {

                if (CKEDITOR.instances[el.id]) return;

                const editor = CKEDITOR.replace(el.id);

                editor.on('change', function() {
                    Livewire.find(
                        el.closest('[wire\\:id]').getAttribute('wire:id')
                    ).set(el.dataset.model, editor.getData());
                });
            });
        }

        // ✅ Livewire v3 browser event (IMPORTANT)
        window.addEventListener('init-ckeditors', () => {
            setTimeout(initCKEditors, 500);
        });

        // repeatable add/remove
        Livewire.hook('message.processed', () => {
            initCKEditors();
        });
    </script> --}}








</div>
