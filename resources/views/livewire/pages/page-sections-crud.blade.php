<div>
    <div class="card mb-3">
        <div class="card-body">
            <h4>
                Manage Sections for:
                <span class="text-primary">{{ $page_name }}</span>
            </h4>
        </div>
    </div>
    {{-- SUCCESS MESSAGE --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="mb-3">
        <label>Select Section</label>

        <select wire:model="section_key" wire:change="loadSection" class="form-control">

            <option value="">-- Select Section --</option>

            @foreach ($this->sections as $section)
                <option value="{{ $section->section_key }}">
                    {{ $section->section_name }}
                </option>
            @endforeach

        </select>
    </div>

    {{-- @if (!empty($schema))
    <pre>{{ print_r($schema, true) }}</pre>
@endif --}}


    @if ($schema)
        @foreach ($schema as $block)
            <h5 class="mt-3">{{ ucfirst($block['group']) }}</h5>

            {{-- ✅ REPEATABLE GROUP (slides, cards etc.) --}}
            @if (!empty($block['repeatable']) && $block['repeatable'] === true)
                @php
                    $rows = $content[$block['group']] ?? [[]];
                @endphp

                @foreach ($rows as $index => $row)
                    <div class="border p-3 mb-3 rounded">

                        <strong>Item {{ $index + 1 }}</strong>

                        @foreach ($block['fields'] as $field)
                            {{-- TEXT --}}
                            @if ($field['type'] === 'text')
                                <input type="text" class="form-control mb-2"
                                    wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"
                                    placeholder="{{ $field['label'] }}">
                            @endif

                            {{-- TEXTAREA --}}
                            @if ($field['type'] === 'textarea')
                                <textarea class="form-control mb-2"
                                    wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"
                                    placeholder="{{ $field['label'] }}"></textarea>
                            @endif

                            {{-- SELECT (textPosition) --}}
                            @if ($field['type'] === 'select')
                                <select class="form-control mb-2"
                                    wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                    <option value="">-- Select --</option>
                                    @foreach ($field['options'] as $option)
                                        <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                                    @endforeach
                                </select>
                            @endif

                            {{-- IMAGE --}}
                            @if ($field['type'] === 'image')
                                <input type="file" class="form-control mb-2"
                                    wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                            @endif
                        @endforeach

                    </div>
                @endforeach

                {{-- ➕ Add new item --}}
                {{-- <button class="btn btn-sm btn-outline-primary"
                    wire:click="$set(
                'content.{{ $block['group'] }}',
                array_merge($content['{{ $block['group'] }}'] ?? [], [[]])
            )">
                    + Add {{ ucfirst($block['group']) }}
                </button> --}}
                <button class="btn btn-sm btn-outline-primary"
    wire:click="addRepeatableItem('{{ $block['group'] }}')">
    + Add {{ ucfirst($block['group']) }}
</button>


                {{-- ✅ NORMAL GROUP (topbar, basic etc.) --}}
            @else
                @foreach ($block['fields'] as $field)
                    @if ($field['type'] === 'text')
                        <input type="text" class="form-control mb-2"
                            wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
                            placeholder="{{ $field['label'] }}">
                    @endif

                    @if ($field['type'] === 'textarea')
                        <textarea class="form-control mb-2" wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
                            placeholder="{{ $field['label'] }}"></textarea>
                    @endif

                    @if ($field['type'] === 'select')
                        <select class="form-control mb-2"
                            wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
                            <option value="">-- Select --</option>
                            @foreach ($field['options'] as $option)
                                <option value="{{ $option }}">{{ ucfirst($option) }}</option>
                            @endforeach
                        </select>
                    @endif
                @endforeach
            @endif
        @endforeach
    @endif

    @if ($section_key)
        <button wire:click="saveSection" class="btn btn-success mt-3">
            Save Section
        </button>
    @endif




</div>
