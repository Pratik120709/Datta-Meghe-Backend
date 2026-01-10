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

            {{-- TITLE --}}
            @if ($section_key)
                <div class="mb-3">
                    <label>Micro Page Title</label>
                    <input type="text" class="form-control" wire:model="title" placeholder="Enter micro page title">
                </div>
            @endif



            @if (is_array($schema) && count($schema))

                @foreach ($schema as $block)
                    <hr>
                    <h5>{{ ucfirst($block['group']) }}</h5>

                    {{-- REPEATABLE GROUP --}}
                    @if (!empty($block['repeatable']))
                        @foreach ($content[$block['group']] ?? [[]] as $index => $row)
                            <div class="border p-3 mb-3 rounded">

                                @foreach ($block['fields'] as $field)
                                    {{-- TEXT --}}
                                    @if ($field['type'] === 'text')
                                        <input type="text" class="form-control mb-2"
                                            placeholder="{{ $field['label'] }}"
                                            wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                    @endif

                                    {{-- TEXTAREA --}}
                                    @if ($field['type'] === 'textarea')
                                        <textarea class="form-control mb-2" placeholder="{{ $field['label'] }}"
                                            wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"></textarea>
                                    @endif




                                    {{-- IMAGE --}}
                                    @if ($field['type'] === 'image')
                                        <input type="file" class="form-control mb-2"
                                            wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                    @endif
                                @endforeach

                            </div>
                        @endforeach

                        {{-- ADD MORE --}}
                        <button type="button" class="btn btn-sm btn-outline-primary"
                            wire:click="addRepeatableItem('{{ $block['group'] }}')">
                            + Add {{ ucfirst($block['group']) }}
                        </button>

                        {{-- NON-REPEATABLE --}}
                    @else
                        @foreach ($block['fields'] as $field)
                            @if ($field['type'] === 'text')
                                <input type="text" class="form-control mb-2" placeholder="{{ $field['label'] }}"
                                    wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
                            @endif

                            @if ($field['type'] === 'textarea')
                                <textarea class="form-control mb-2" placeholder="{{ $field['label'] }}"
                                    wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"></textarea>
                            @endif



                            {{-- IMAGE --}}
                            @if ($field['type'] === 'image')
                                <input type="file" class="form-control mb-2"
                                    wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
                            @endif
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

            <table class="table table-bordered">
                <tr>
                    <th>Title</th>
                    <th>Action</th>
                </tr>

                @foreach ($microPages as $mp)
                    <tr>
                        <td>{{ $mp->micro_title }}</td>
                        <td>
                            <button class="btn btn-sm btn-warning" wire:click="edit({{ $mp->mp_id }})">
                                Edit
                            </button>

                        </td>
                    </tr>
                @endforeach
            </table>




        </div>
    </div>

</div>
