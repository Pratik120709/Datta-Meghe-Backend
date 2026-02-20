<div>

    {{-- ================= PAGE HEADER ================= --}}
    <div class="card mt-3 border-0 shadow-sm">
        <div class="card-body d-flex align-items-center justify-content-between flex-wrap gap-2">

            <h5 class="mb-0">
                Manage Sections for:
                <span class="text-warning fw-semibold">{{ $page_name }}</span>
            </h5>

            <div class="d-flex gap-2">
                <button wire:click="openForm" class="btn btn-warning rounded-pill btn-sm">
                    <i class="mdi mdi-plus"></i> Add Section
                </button>

                @if (auth()->user()->role === 'super_admin')
                    <a href="{{ route('super.pages') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
                        <i class="mdi mdi-arrow-left"></i> Back to Pages
                    </a>
                @elseif (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.pages') }}" class="btn btn-outline-secondary rounded-pill btn-sm">
                        <i class="mdi mdi-arrow-left"></i> Back to Pages
                    </a>
                @endif
            </div>

        </div>
    </div>

    {{-- ================= SUCCESS MESSAGE ================= --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mt-3"
            role="alert">
            <i class="mdi mdi-check-circle-outline fs-18"></i>
            <span>{{ session('success') }}</span>
            <button class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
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
                @foreach ($schema as $block)
                    @if (!empty($block['repeatable']))
                        @include('livewire.pages.groups.repeatable', [
                            'block' => $block,
                            'content' => $content,
                        ])
                    @else
                        @include('livewire.pages.groups.normal', [
                            'block' => $block,
                            'content' => $content,
                        ])
                    @endif
                @endforeach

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
{{-- <script>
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
</script> --}}

{{-- <script>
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
</script> --}}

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



