<div class="container-fluid py-4">

    {{-- ===== PAGE HEADER ===== --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-1">
                    <li class="breadcrumb-item text-muted">{{ $pageName }}</li>
                    <li class="breadcrumb-item text-muted">{{ $sectionName }}</li>
                    <li class="breadcrumb-item active fw-semibold">{{ $cardTitle }}</li>
                </ol>
            </nav>
            <h4 class="mb-0 fw-bold">{{ $cardTitle }}</h4>
        </div>
        <button type="submit" form="subpage-form" class="btn btn-success px-4">
            <i class="bi bi-check-circle me-1"></i> Save Changes
        </button>
    </div>

    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form id="subpage-form" wire:submit.prevent="saveSubPage">

        {{-- ===== TABS SECTION ===== --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center gap-2">
                    <h6 class="mb-0 fw-semibold">Tabs</h6>
                    <span class="badge bg-primary bg-opacity-10 text-primary">{{ count($content['tabs']) }}</span>
                </div>
                <button type="button" class="btn btn-primary btn-sm px-3"
                    wire:click="addRepeatableItem('tabs')">
                    <i class="bi bi-plus-lg me-1"></i> Add Tab
                </button>
            </div>

            <div class="card-body p-3">
                @forelse ($content['tabs'] as $i => $tab)
                    <div class="border rounded-2 mb-2" wire:key="tab-{{ $i }}">

                        {{-- Tab Row Header --}}
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-light rounded-2"
                            style="cursor:pointer;"
                            wire:click="$set('openTabIndex', {{ $openTabIndex === $i ? 'null' : $i }})">

                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-chevron-{{ $openTabIndex === $i ? 'down' : 'right' }} text-muted small"></i>
                                <span class="fw-medium">{{ $tab['tab_label'] ?: 'Tab ' . ($i + 1) }}</span>
                                @if($tab['tab_id'])
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary font-monospace small">{{ $tab['tab_id'] }}</span>
                                @endif
                            </div>

                            <button type="button" class="btn btn-outline-danger btn-sm"
                                wire:click.stop="removeRepeatableItem('tabs', {{ $i }})">
                                <i class="bi bi-trash3">X</i>
                            </button>
                        </div>

                        {{-- Tab Expanded Body --}}
                        @if ($openTabIndex === $i)
                            <div class="p-3 border-top">
                                <div class="row g-3">
                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-1">Tab ID</label>
                                        <input class="form-control form-control-sm"
                                            wire:model.defer="content.tabs.{{ $i }}.tab_id"
                                            placeholder="e.g. undergraduate">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-1">Tab Label</label>
                                        <input class="form-control form-control-sm"
                                            wire:model.defer="content.tabs.{{ $i }}.tab_label"
                                            placeholder="e.g. Undergraduate">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-1">Icon Name</label>
                                        <input class="form-control form-control-sm"
                                            wire:model.defer="content.tabs.{{ $i }}.icon"
                                            placeholder="e.g. bi-mortarboard">
                                    </div>
                                </div>
                            </div>
                        @endif

                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-folder2-open fs-2 d-block mb-2 opacity-50"></i>
                        <p class="mb-0 small">No tabs yet. Click <strong>+ Add Tab</strong> to get started.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ===== PROGRAMS SECTION ===== --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center gap-2">
                    <h6 class="mb-0 fw-semibold">Programs</h6>
                    <span class="badge bg-success bg-opacity-10 text-success">{{ count($content['programs']) }}</span>
                </div>
                <button type="button" class="btn btn-success btn-sm px-3"
                    wire:click="addRepeatableItem('programs')">
                    <i class="bi bi-plus-lg me-1"></i> Add Program
                </button>
            </div>

            <div class="card-body p-3">
                @forelse ($content['programs'] as $i => $program)
                    <div class="border rounded-2 mb-2" wire:key="program-{{ $i }}">

                        {{-- Program Row Header --}}
                        <div class="d-flex justify-content-between align-items-center px-3 py-2 bg-light rounded-2"
                            style="cursor:pointer;"
                            wire:click="$set('openProgramIndex', {{ $openProgramIndex === $i ? 'null' : $i }})">

                            <div class="d-flex align-items-center gap-2">
                                <i class="bi bi-chevron-{{ $openProgramIndex === $i ? 'down' : 'right' }} text-muted small"></i>
                                <span class="fw-medium">{{ $program['title'] ?: 'Program ' . ($i + 1) }}</span>
                                @if($program['category'])
                                    <span class="badge bg-success bg-opacity-10 text-success text-capitalize small">{{ $program['category'] }}</span>
                                @endif
                                @if($program['tab_id'])
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary font-monospace small">{{ $program['tab_id'] }}</span>
                                @endif
                            </div>

                            <button type="button" class="btn btn-outline-danger btn-sm"
                                wire:click.stop="removeRepeatableItem('programs', {{ $i }})">
                                <i class="bi bi-trash3">X</i>
                            </button>
                        </div>

                        {{-- Program Expanded Body --}}
                        @if ($openProgramIndex === $i)
                            <div class="p-3 border-top">
                                <div class="row g-3">

                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-1">Tab</label>
                                        <select class="form-select form-select-sm"
                                            wire:model.defer="content.programs.{{ $i }}.tab_id">
                                            <option value="">— Select Tab —</option>
                                            @foreach ($content['tabs'] as $tab)
                                                <option value="{{ $tab['tab_id'] }}">{{ $tab['tab_label'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-1">Category</label>
                                        <select class="form-select form-select-sm"
                                            wire:model.defer="content.programs.{{ $i }}.category">
                                            <option value="">— Select Category —</option>
                                            <option value="undergraduate">Undergraduate</option>
                                            <option value="postgraduate">Postgraduate</option>
                                            <option value="diploma">Diploma</option>
                                            <option value="certificate">Certificate</option>
                                        </select>
                                    </div>

                                    <div class="col-md-4">
                                        <label class="form-label small text-muted mb-1">Program Title</label>
                                        <input class="form-control form-control-sm"
                                            wire:model.defer="content.programs.{{ $i }}.title"
                                            placeholder="e.g. B.Sc Computer Science">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label small text-muted mb-1">College Name</label>
                                        <input class="form-control form-control-sm"
                                            wire:model.defer="content.programs.{{ $i }}.college_name"
                                            placeholder="e.g. Faculty of Engineering">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label small text-muted mb-1">Eligibility</label>
                                        <input class="form-control form-control-sm"
                                            wire:model.defer="content.programs.{{ $i }}.eligibility"
                                            placeholder="e.g. 10+2">
                                    </div>

                                    <div class="col-md-3">
                                        <label class="form-label small text-muted mb-1">Duration</label>
                                        <input class="form-control form-control-sm"
                                            wire:model.defer="content.programs.{{ $i }}.duration"
                                            placeholder="e.g. 4 Years">
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label small text-muted mb-1">Description</label>
                                        <textarea class="form-control form-control-sm" rows="3"
                                            wire:model.defer="content.programs.{{ $i }}.description"
                                            placeholder="Brief description of the program..."></textarea>
                                    </div>

                                </div>
                            </div>
                        @endif

                    </div>
                @empty
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-journal-bookmark fs-2 d-block mb-2 opacity-50"></i>
                        <p class="mb-0 small">No programs yet. Click <strong>+ Add Program</strong> to get started.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- ===== SETTINGS SECTION ===== --}}
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white border-bottom py-3">
                <div class="d-flex align-items-center gap-2">
                    <h6 class="mb-0 fw-semibold">Settings</h6>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label small text-muted mb-1">Apply Button Label</label>
                        <input class="form-control"
                            wire:model.defer="content.settings.apply_label"
                            placeholder="e.g. Apply Now">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small text-muted mb-1">Popup Title</label>
                        <input class="form-control"
                            wire:model.defer="content.settings.popup_title"
                            placeholder="e.g. Apply for Admission">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small text-muted mb-1">NoPaperForm ID</label>
                        <input class="form-control"
                            wire:model.defer="content.settings.nopaperform_id"
                            placeholder="e.g. npf_abc123">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label small text-muted mb-1">Search Placeholder</label>
                        <input class="form-control"
                            wire:model.defer="content.settings.search_placeholder"
                            placeholder="e.g. Search programs...">
                    </div>

                </div>
            </div>

            <div class="card-footer bg-white border-top d-flex justify-content-end py-3">
                <button type="submit" class="btn btn-success px-4">
                    <i class="bi bi-check-circle me-1"></i> Save Changes
                </button>
            </div>
        </div>

    </form>
</div>
