<div>
    <div class="card">
        <div class="card-body">

            {{-- SUCCESS --}}
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif


            {{-- SECTION SELECT --}}
            <div class="mb-3">
                <label>Micro Page Section</label>
                <select class="form-control" wire:model="section_key" wire:change="loadSection">
                    <option value="">-- Select Section --</option>
                    @foreach ($microSections as $sec)
                        <option value="{{ $sec->section_key }}">
                            {{ $sec->section_name }}
                        </option>
                    @endforeach
                </select>
            </div>


            {{-- CTA SELECT --}}
            @if (count($ctaButtons) > 0)
                <div class="mb-3">
                    <label class="form-label">Select CTA Button</label>

                    <select class="form-control" wire:model.defer="cta_key">
                        <option value="">-- Select Button --</option>

                        @foreach ($ctaButtons as $cta)
                            <option value="{{ $cta['cta_key'] }}">
                                {{ $cta['label'] }}
                            </option>
                        @endforeach
                    </select>

                    <small class="text-muted">
                        Selected CTA Key: {{ $cta_key }}
                    </small>
                </div>
            @endif

            {{-- TITLE --}}
            @if ($section_key)
                <div class="mb-3">
                    <label>Micro Page Title</label>
                    <input type="text" class="form-control" wire:model="title" placeholder="Enter micro page title">
                </div>
                {{-- SLUG --}}
                <div class="mb-3">
                    <label>Micro Page Slug (URL)</label>
                    <input type="text" class="form-control" wire:model.defer="slug" placeholder="e.g. key-officials">
                    <small class="text-muted">
                        URL will be: /page-slug/<b>this-slug</b>
                    </small>
                </div>
            @endif




            @if (is_array($schema) && count($schema))

                @foreach ($schema as $block)
                    <hr>
                    <h5 class="mb-3">{{ ucfirst(str_replace('_', ' ', $block['group'])) }}</h5>

                    {{-- REPEATABLE GROUP --}}
                    @if (!empty($block['repeatable']))
                        @foreach ($content[$block['group']] ?? [[]] as $index => $row)
                            <div class="border rounded p-3 mb-3 bg-light">

                                @foreach ($block['fields'] as $field)
                                    {{-- SHOW_IF CONDITION --}}
                                    @php
                                        $show = true;
                                        if (isset($field['show_if'])) {
                                            foreach ($field['show_if'] as $key => $value) {
                                                if (($row[$key] ?? null) !== $value) {
                                                    $show = false;
                                                }
                                            }
                                        }
                                    @endphp

                                    @if ($show)
                                        {{-- TEXT --}}
                                        @if ($field['type'] === 'text')
                                            <input type="text" class="form-control mb-2"
                                                placeholder="{{ $field['label'] ?? '' }}"
                                                wire:model.defer="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                        @endif

                                        {{-- TEXTAREA --}}
                                        @if ($field['type'] === 'textarea')
                                            <textarea class="form-control mb-2" placeholder="{{ $field['label'] ?? '' }}"
                                                wire:model.defer="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"></textarea>
                                        @endif

                                        {{-- SELECT --}}
                                        @if ($field['type'] === 'select')
                                            <select class="form-control mb-2"
                                                wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                                <option value="">-- Select {{ $field['label'] ?? '' }} --
                                                </option>
                                                @foreach ($field['options'] ?? [] as $option)
                                                    <option value="{{ $option }}">{{ ucfirst($option) }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        @endif

                                        

                                        {{-- FILE (Image / Excel / PDF) --}}
                                        {{-- @if ($field['type'] === 'file')
                                            <input type="file" class="form-control mb-2"
                                                wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                        @endif --}}
                                        {{-- TABLE EXCEL --}}
                                        @if ($field['type'] === 'file' && $field['name'] === 'excel_file')
                                            <input type="file"
                                                wire:model="content.content_blocks.{{ $index }}.excel_file"
                                                accept=".xlsx,.xls">
                                        @endif
                                    @endif
                                @endforeach

                                {{-- REMOVE ITEM --}}
                                <button type="button" class="btn btn-sm btn-outline-danger"
                                    wire:click="removeRepeatableItem('{{ $block['group'] }}', {{ $index }})">
                                    Remove
                                </button>

                            </div>
                        @endforeach

                        {{-- ADD MORE --}}
                        <button type="button" class="btn btn-sm btn-outline-primary mb-4"
                            wire:click="addRepeatableItem('{{ $block['group'] }}')">
                            + Add {{ ucfirst(str_replace('_', ' ', $block['group'])) }}
                        </button>

                        {{-- NON-REPEATABLE GROUP --}}
                    @else
                        @foreach ($block['fields'] as $field)
                            {{-- TEXT --}}
                            @if ($field['type'] === 'text')
                                <input type="text" class="form-control mb-2"
                                    placeholder="{{ $field['label'] ?? '' }}"
                                    wire:model.defer="content.{{ $block['group'] }}.{{ $field['name'] }}">
                            @endif

                            {{-- TEXTAREA --}}
                            @if ($field['type'] === 'textarea')
                                <textarea class="form-control mb-2" placeholder="{{ $field['label'] ?? '' }}"
                                    wire:model.defer="content.{{ $block['group'] }}.{{ $field['name'] }}"></textarea>
                            @endif

                            {{-- FILE --}}
                            {{-- @if ($field['type'] === 'file')
                                <input type="file" class="form-control mb-2"
                                    wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                            @endif --}}
                            @if ($field['type'] === 'file' && $field['name'] === 'excel_file')
                                <input type="file"
                                    wire:model="content.content_blocks.{{ $index }}.excel_file"
                                    accept=".xlsx,.xls">
                            @endif

                            {{-- img --}}
                            {{-- @if ($field['type'] === 'image')
                                <input type="file" wire:model.defer="content.content_blocks.{{ $index }}.img"
                                    accept="image/*">

                                @if (isset($content['content_blocks'][$index]['img']) && is_string($content['content_blocks'][$index]['img']))
                                    <img src="{{ asset('storage/' . $content['content_blocks'][$index]['img']) }}"
                                        width="80">
                                @endif
                            @endif --}}

                             {{-- @if ($field['type'] === 'image')
                                    @if (isset($content[$group][$field['name']]))
                                        @if ($content[$group][$field['name']] instanceof \Livewire\TemporaryUploadedFile)
                                            <img src="{{ $content[$group][$field['name']]->temporaryUrl() }}"
                                                width="120">
                                        @elseif (is_string($content[$group][$field['name']]))
                                            <img src="{{ asset('storage/' . $content[$group][$field['name']]) }}"
                                                width="120">
                                        @endif
                                    @endif

                                    <input type="file"
                                        wire:model.defer="content.{{ $group }}.{{ $field['name'] }}"
                                        accept="image/*">
                                @endif --}}
                        @endforeach
                    @endif
                @endforeach

            @endif


            @if ($schema)
                <button class="btn btn-success mt-4 w-100" wire:click="save">
                    {{ $editId ? 'Update Micro Page' : 'Save Micro Page' }}
                </button>
            @endif

            <hr>
            <h4>Saved Micro Pages</h4>

            @if ($microPages->count())

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Title</th>
                            <th>Button</th>
                            <th>Section</th>
                            <th>Status</th>
                            <th width="180">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($microPages as $index => $page)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $page->title }}</td>
                                <td>{{ $page->cta_key }}</td>
                                <td>
                                    <span class="badge bg-{{ $page->status ? 'success' : 'secondary' }}">
                                        {{ $page->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>
                                    <button type="button" class="btn btn-sm btn-primary"
                                        wire:click="editPage({{ $page->mp_id }})">
                                        Edit
                                    </button>


                                    <button class="btn btn-sm btn-danger" wire:click="deletePage({{ $page->mp_id }})"
                                        onclick="confirm('Are you sure?') || event.stopImmediatePropagation()">
                                        Delete
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted">No micro pages found.</p>
            @endif




        </div>
    </div>

</div>
