<div>

    {{-- PAGE HEADER --}}
    <div class="card mt-3">
        <div class="card-body">
            <h4>
                Manage Sections for:
                <span class="text-primary">{{ $page_name }}</span>
            </h4>
        </div>
    </div>

    {{-- SUCCESS MESSAGE --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- ADD BUTTON --}}
    <button wire:click="openForm" class="btn btn-primary mb-3">
        Add Section
    </button>

    {{-- ================= TABLE / LIST (ALWAYS VISIBLE) ================= --}}
    <livewire:pages.partials.sections-list :page="$page_id" />

    {{-- ================= DRAWER ================= --}}
    @if ($showForm)

        {{-- OVERLAY --}}
        <div class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"
             style="z-index:1040"
             wire:click="closeForm"></div>

        {{-- RIGHT DRAWER --}}
        <div class="position-fixed top-0 end-0 bg-white shadow"
             style="width:420px; height:100vh; z-index:1050">

            {{-- HEADER --}}
            <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
                <h5 class="mb-0">Add Section</h5>
                <button class="btn-close" wire:click="closeForm"></button>
            </div>

            {{-- BODY --}}
            <div class="p-3 overflow-auto" style="height: calc(100vh - 60px)">

                {{-- SELECT SECTION --}}
                <div class="mb-3">
                    <label>Select Section</label>
                    <select wire:model="section_key"
                            wire:change="loadSection"
                            class="form-control">
                        <option value="">-- Select Section --</option>
                        @foreach ($this->sections as $section)
                            <option value="{{ $section->section_key }}">
                                {{ $section->section_name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- DYNAMIC FORM --}}
                @if (!empty($schema))
                    @foreach ($schema as $block)
                        <h6 class="mt-3">{{ ucfirst($block['group']) }}</h6>

                        @foreach ($block['fields'] as $field)

                            @if ($field['type'] === 'text')
                                <input type="text"
                                       class="form-control mb-2"
                                       wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
                                       placeholder="{{ $field['label'] }}">
                            @endif

                            @if ($field['type'] === 'textarea')
                                <textarea class="form-control mb-2"
                                          wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
                                          placeholder="{{ $field['label'] }}"></textarea>
                            @endif

                        @endforeach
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

    @if ($section_key)
        <button wire:click="saveSection" class="btn btn-success mt-3">
            Save Section
        </button>
    @endif




</div> 
