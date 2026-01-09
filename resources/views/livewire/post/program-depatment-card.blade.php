<div>
    <div class="card">
        <div class="card-body">
            <h4>Create Post</h4>

            <div class="mb-3">
                <label>Page</label>
                <select wire:model="page_id" class="form-control">
                    <option value="">Select Page</option>
                    @foreach ($pages as $page)
                        <option value="{{ $page->id }}">{{ $page->page_title }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Category</label>
                <select wire:model="section_key" wire:change="loadSection" class="form-control">
                    <option value="">Select Category</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->section_key }}">
                            {{ $cat->section_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <livewire:post.all-posts-list :page="$page_id" :section="$section_key" />


            {{-- SUCCESS MESSAGE --}}
            @if (session()->has('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if (is_array($schema) && count($schema))

                @foreach ($schema as $block)
                    @if (!is_array($block) || !isset($block['group'], $block['fields']))
                        @continue
                    @endif

                    <h5 class="mt-4">{{ ucfirst($block['group']) }}</h5>

                    {{-- ================= REPEATABLE GROUP ================= --}}
                    @if (!empty($block['repeatable']) && $block['repeatable'] === true)
                        @php
                            $rows = $content[$block['group']] ?? [[]];
                        @endphp

                        @foreach ($rows as $index => $row)
                            <div class="border p-3 mb-3 rounded">

                                <strong>Item {{ $index + 1 }}</strong>

                                @foreach ($block['fields'] as $field)
                                    @if (!isset($field['type'], $field['name']))
                                        @continue
                                    @endif

                                    {{-- TEXT --}}
                                    @if ($field['type'] === 'text')
                                        <input type="text" class="form-control mb-2"
                                            wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"
                                            placeholder="{{ $field['label'] ?? '' }}">
                                    @endif

                                    {{-- TEXTAREA --}}
                                    @if ($field['type'] === 'textarea')
                                        <textarea class="form-control mb-2"
                                            wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}"
                                            placeholder="{{ $field['label'] ?? '' }}"></textarea>
                                    @endif

                                    {{-- IMAGE --}}
                                    @if ($field['type'] === 'image')
                                        <input type="file" class="form-control mb-2"
                                            wire:model="content.{{ $block['group'] }}.{{ $index }}.{{ $field['name'] }}">
                                    @endif
                                @endforeach

                            </div>
                        @endforeach

                        <button type="button" class="btn btn-sm btn-outline-primary"
                            wire:click="addRepeatableItem('{{ $block['group'] }}')">
                            + Add {{ ucfirst($block['group']) }}
                        </button>

                        {{-- ================= NORMAL GROUP ================= --}}
                    @else
                        @foreach ($block['fields'] as $field)
                            @if (!isset($field['type'], $field['name']))
                                @continue
                            @endif

                            {{-- TOGGLE --}}
                            @if ($field['type'] === 'toggle')
                                <div class="form-check form-switch mb-2">
                                    <input class="form-check-input" type="checkbox"
                                        wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
                                    <label class="form-check-label">
                                        {{ $field['label'] ?? '' }}
                                    </label>
                                </div>
                            @endif

                            {{-- TEXT --}}
                            @if ($field['type'] === 'text')
                                <input type="text" class="form-control mb-2"
                                    wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
                                    placeholder="{{ $field['label'] ?? '' }}">
                            @endif

                            {{-- TEXTAREA --}}
                            @if ($field['type'] === 'textarea')
                                <textarea class="form-control mb-2" wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
                                    placeholder="{{ $field['label'] ?? '' }}"></textarea>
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

            {{-- <button wire:click="createPost" class="btn btn-success">
            Continue
        </button> --}}
            @if ($section_key)
                <button wire:click="saveSection" class="btn btn-success mt-3">
                    Save Section
                </button>
            @endif
        </div>
    </div>




</div>
