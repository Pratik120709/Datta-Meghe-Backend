<div class="card">
    <div class="card-body">

        {{-- <h4>
            {{ $pageName }}
            <small class="text-muted">
                / {{ $sectionName }} / {{ $cardTitle }}
            </small>
        </h4>

        <hr> --}}

        <form wire:submit.prevent="saveSubPage">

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

                    @foreach ($content['tabs'] as $i => $tab)
                        <div class="card mb-2" wire:key="tab-{{ $i }}">
                            <div class="card-header d-flex justify-content-between"
                                wire:click.stop="$set('openTabIndex', {{ $openTabIndex === $i ? 'null' : $i }})">

                                <strong>{{ $tab['tab_label'] ?? 'Tab ' . ($i + 1) }}</strong>
                                <span>{{ $openTabIndex === $i ? '−' : '+' }}</span>
                            </div>

                            @if ($openTabIndex === $i)
                                <div class="card-body">
                                    <input class="form-control mb-2"
                                        wire:model.defer="content.tabs.{{ $i }}.tab_id"
                                        placeholder="Tab ID">

                                    <input class="form-control mb-2"
                                        wire:model.defer="content.tabs.{{ $i }}.tab_label"
                                        placeholder="Tab Label">

                                    <input class="form-control mb-2"
                                        wire:model.defer="content.tabs.{{ $i }}.icon"
                                        placeholder="Icon Name">
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <button type="button" class="btn btn-outline-primary btn-sm"
                        wire:click.stop="addRepeatableItem('tabs')">
                        + Add Tab
                    </button>

                    {{-- ================= PROGRAMS ================= --}}
                    <h5 class="mt-4">Programs</h5>

                    @foreach ($content['programs'] as $i => $program)
                        <div class="card mb-3" wire:key="program-{{ $i }}">
                            <div class="card-header d-flex justify-content-between"
                                wire:click.stop="$set('openProgramIndex', {{ $openProgramIndex === $i ? 'null' : $i }})">

                                <strong>{{ $program['title'] ?? 'Program ' . ($i + 1) }}</strong>
                                <span>{{ $openProgramIndex === $i ? '−' : '+' }}</span>
                            </div>

                            @if ($openProgramIndex === $i)
                                <div class="card-body">

                                    <select class="form-control mb-2"
                                        wire:model.defer="content.programs.{{ $i }}.tab_id">
                                        <option value="">Select Tab</option>
                                        @foreach ($content['tabs'] as $tab)
                                            <option value="{{ $tab['tab_id'] }}">
                                                {{ $tab['tab_label'] }}
                                            </option>
                                        @endforeach
                                    </select>

                                    <select class="form-control mb-2"
                                        wire:model.defer="content.programs.{{ $i }}.category">
                                        <option value="">Category</option>
                                        <option value="undergraduate">Undergraduate</option>
                                        <option value="postgraduate">Postgraduate</option>
                                        <option value="diploma">Diploma</option>
                                        <option value="certificate">Certificate</option>
                                    </select>

                                    <input class="form-control mb-2"
                                        wire:model.defer="content.programs.{{ $i }}.title"
                                        placeholder="Program Title">

                                    <input class="form-control mb-2"
                                        wire:model.defer="content.programs.{{ $i }}.college_name"
                                        placeholder="College Name">

                                    <input class="form-control mb-2"
                                        wire:model.defer="content.programs.{{ $i }}.eligibility"
                                        placeholder="Eligibility">

                                    <input class="form-control mb-2"
                                        wire:model.defer="content.programs.{{ $i }}.duration"
                                        placeholder="Duration">

                                    <textarea class="form-control" wire:model.defer="content.programs.{{ $i }}.description"
                                        placeholder="Description"></textarea>
                                </div>
                            @endif
                        </div>
                    @endforeach

                    <button type="button" class="btn btn-outline-primary btn-sm"
                        wire:click.stop="addRepeatableItem('programs')">
                        + Add Program
                    </button>

                    {{-- ================= SETTINGS ================= --}}
                    <h5 class="mt-4">Settings</h5>

                    <input class="form-control mb-2" wire:model.defer="content.settings.apply_label"
                        placeholder="Apply Button Label">

                    <input class="form-control mb-2" wire:model.defer="content.settings.popup_title"
                        placeholder="Popup Title">

                    <input class="form-control mb-2" wire:model.defer="content.settings.nopaperform_id"
                        placeholder="NoPaperForm ID">

                    <input class="form-control mb-3" wire:model.defer="content.settings.search_placeholder"
                        placeholder="Search Placeholder">

                    {{-- ✅ FINAL SAVE BUTTON --}}
                    {{-- <button type="submit" class="btn btn-success">
                        Save Sub Page
                    </button> --}}

                    <button type="submit" class="btn btn-success">
                        Save Sub Page
                    </button>



                </div>
            </div>

        </form>



    </div>
</div>
