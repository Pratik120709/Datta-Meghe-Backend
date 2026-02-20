<div class="card">
    <div class="card-body">

        <h4>
            {{ $pageName }}
            <small class="text-muted">
                / {{ $sectionName }} / {{ $cardTitle }}
            </small>
        </h4>

        <hr>

        {{-- SUCCESS MESSAGE --}}
        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- ================= TABS ================= --}}
        <h5 class="mt-4">Tabs</h5>

        {{-- @foreach ($content['tabs'] ?? [[]] as $i => $tab)
            <div class="card mb-2">
                <div class="card-header d-flex justify-content-between" style="cursor:pointer"
                    wire:click="$set('openTabIndex', {{ $openTabIndex === $i ? 'null' : $i }})">

                    <strong>{{ $tab['label'] ?? 'Tab ' . ($i + 1) }}</strong>
                    <span>{{ $openTabIndex === $i ? '−' : '+' }}</span>
                </div>

                @if ($openTabIndex === $i)
                    <div class="card-body">
                        <input class="form-control mb-2" placeholder="Tab ID"
                            wire:model="content.tabs.{{ $i }}.id">

                        <input class="form-control mb-2" placeholder="Tab Label"
                            wire:model="content.tabs.{{ $i }}.label">

                        <input class="form-control mb-2" placeholder="Icon Name"
                            wire:model="content.tabs.{{ $i }}.icon">
                    </div>
                @endif
            </div>
        @endforeach --}}
        @foreach ($content['tabs'] as $i => $tab)
            <div class="card mb-2">
                <div class="card-header d-flex justify-content-between"
                    wire:click="$set('openTabIndex', {{ $openTabIndex === $i ? 'null' : $i }})">

                    <strong>{{ $tab['tab_label'] ?: 'Tab ' . ($i + 1) }}</strong>
                    <span>{{ $openTabIndex === $i ? '−' : '+' }}</span>
                </div>

                @if ($openTabIndex === $i)
                    <div class="card-body">
                        <input class="form-control mb-2" placeholder="Tab ID (ug / pg)"
                            wire:model="content.tabs.{{ $i }}.tab_id">

                        <input class="form-control mb-2" placeholder="Tab Label"
                            wire:model="content.tabs.{{ $i }}.tab_label">

                        <input class="form-control mb-2" placeholder="Icon Name"
                            wire:model="content.tabs.{{ $i }}.icon">
                    </div>
                @endif
            </div>
        @endforeach


        <button class="btn btn-outline-primary btn-sm" wire:click="addRepeatableItem('tabs')">
            + Add Tab
        </button>

        {{-- ================= PROGRAMS ================= --}}
        <h5 class="mt-4">Programs</h5>

        @foreach ($content['programs'] as $i => $program)
            <div class="card mb-3">
                <div class="card-header d-flex justify-content-between"
                    wire:click="$set('openProgramIndex', {{ $openProgramIndex === $i ? 'null' : $i }})">

                    <strong>{{ $program['title'] ?: 'Program ' . ($i + 1) }}</strong>
                    <span>{{ $openProgramIndex === $i ? '−' : '+' }}</span>
                </div>

                @if ($openProgramIndex === $i)
                    <div class="card-body">

                        {{-- LINK TAB --}}
                        <select class="form-control mb-2" wire:model="content.programs.{{ $i }}.tab_id">
                            <option value="">Select Tab</option>
                            @foreach ($content['tabs'] as $tab)
                                <option value="{{ $tab['tab_id'] }}">
                                    {{ $tab['tab_label'] }}
                                </option>
                            @endforeach
                        </select>

                        {{-- CATEGORY --}}
                        <select class="form-control mb-2" wire:model="content.programs.{{ $i }}.category">
                            <option value="">Program Category</option>
                            <option value="undergraduate">Undergraduate</option>
                            <option value="postgraduate">Postgraduate</option>
                            <option value="diploma">Diploma</option>
                            <option value="certificate">Certificate</option>
                        </select>

                        <input class="form-control mb-2" placeholder="Program Title"
                            wire:model="content.programs.{{ $i }}.title">

                        <input class="form-control mb-2" placeholder="College Name"
                            wire:model="content.programs.{{ $i }}.college_name">

                        <input class="form-control mb-2" placeholder="Eligibility"
                            wire:model="content.programs.{{ $i }}.eligibility">

                        <input class="form-control mb-2" placeholder="Duration"
                            wire:model="content.programs.{{ $i }}.duration">

                        <textarea class="form-control" placeholder="Description" wire:model="content.programs.{{ $i }}.description"></textarea>
                    </div>
                @endif
            </div>
        @endforeach


        <button class="btn btn-outline-primary btn-sm" wire:click="addRepeatableItem('programs')">
            + Add Program
        </button>

        {{-- ================= SETTINGS ================= --}}
        <h5 class="mt-4">Settings</h5>

        <input class="form-control mb-2" placeholder="Apply Button Label" wire:model="content.settings.apply_label">

        <input class="form-control mb-2" placeholder="Popup Title" wire:model="content.settings.popup_title">

        <input class="form-control mb-2" placeholder="NoPaperForm ID" wire:model="content.settings.nopaperform_id">

        <input class="form-control mb-3" placeholder="Search Placeholder"
            wire:model="content.settings.search_placeholder">

        <button class="btn btn-success" wire:click="saveSubPage">
            Save Sub Page
        </button>

    </div>
</div>
