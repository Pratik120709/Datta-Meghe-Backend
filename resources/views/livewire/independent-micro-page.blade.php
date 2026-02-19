<div class="container-xxl flex-grow-1 container-p-y">

    {{-- HEADER --}}
    <div class="card mb-4">
        <div class="card-body">
            <h4 class="mb-0">
                Independent Micro Pages
                <span class="text-muted">
                    ({{ $parentSection->page->title ?? $page_slug }})
                </span>
            </h4>
        </div>
    </div>

    {{-- SUCCESS --}}
    @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- <div class="row"> --}}

        {{-- ================= LEFT FORM ================= --}}
        <div class="col-lg-12">

            <div class="card mb-4">
                <div class="card-body">

                    {{-- CTA --}}
                    @if(count($ctaButtons))
                        <div class="mb-3">
                            <label class="form-label">CTA</label>
                            <select wire:model="cta_key" class="form-control">
                                <option value="">-- Select CTA --</option>
                                @foreach($ctaButtons as $cta)
                                    <option value="{{ $cta['cta_key'] }}">
                                        {{ $cta['label'] ?? 'View More' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif

                    {{-- TITLE --}}
                    <div class="mb-3">
                        <label class="form-label">Micro Page Title</label>
                        <input type="text" class="form-control"
                            wire:model.defer="title">
                    </div>

                    {{-- SLUG --}}
                    <div class="mb-3">
                        <label class="form-label">Slug</label>
                        <input type="text" class="form-control"
                            wire:model.defer="slug">
                    </div>

                    {{-- SCHEMA --}}
                    <div class="mb-3">
                        <label class="form-label">Section Type</label>
                        <select wire:model="section_key"
                                wire:change="loadSection"
                                class="form-control">
                            <option value="">-- Select Section --</option>
                            @foreach($microSections as $section)
                                <option value="{{ $section->section_key }}">
                                    {{ $section->section_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                </div>
            </div>

            {{-- ================= DYNAMIC FORM ================= --}}
            @if(count($schema))
                <div class="card mb-4">
                    <div class="card-body">

                        @foreach($schema as $block)
                            @php
                                $group = $block['group'];
                                $repeatable = $block['repeatable'] ?? false;
                                $rows = $repeatable
                                    ? ($content[$group] ?? [[]])
                                    : [ $content[$group] ?? [] ];
                            @endphp

                            <h5 class="text-primary mb-3">
                                {{ ucfirst(str_replace('_',' ',$group)) }}
                            </h5>

                            @foreach($rows as $index => $row)
                                <div class="border rounded p-3 mb-3">

                                    @if($repeatable && count($rows) > 1)
                                        <button class="btn btn-sm btn-danger mb-2"
                                            wire:click="removeRepeatableItem('{{ $group }}', {{ $index }})">
                                            Remove
                                        </button>
                                    @endif

                                    @foreach($block['fields'] as $field)
                                        @php
                                            $name = $field['name'];
                                            $path = $repeatable
                                                ? "content.$group.$index.$name"
                                                : "content.$group.$name";
                                        @endphp

                                        @if($field['type'] === 'text')
                                            <input type="text" class="form-control mb-2"
                                                wire:model.defer="{{ $path }}">
                                        @endif

                                        @if($field['type'] === 'textarea')
                                            <textarea class="form-control mb-2"
                                                wire:model.defer="{{ $path }}"></textarea>
                                        @endif

                                        @if($field['type'] === 'image')
                                            <input type="file" class="form-control mb-2"
                                                wire:model="{{ $path }}">
                                        @endif

                                        @if($field['type'] === 'editor')
                                            <div wire:ignore>
                                                <input type="hidden"
                                                    id="trix-{{ $group }}-{{ $index }}-{{ $name }}"
                                                    value="{{ data_get($content, "$group.$index.$name") }}"
                                                    data-path="{{ $path }}">
                                                <trix-editor
                                                    input="trix-{{ $group }}-{{ $index }}-{{ $name }}">
                                                </trix-editor>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endforeach

                            @if($repeatable)
                                <button class="btn btn-sm btn-outline-primary"
                                    wire:click="addRepeatableItem('{{ $group }}')">
                                    + Add {{ ucfirst($group) }}
                                </button>
                            @endif
                        @endforeach
                    </div>
                </div>
            @endif

            @if($section_key)
                <button wire:click="save"
                    class="btn btn-success w-100">
                    Save Micro Page
                </button>
            @endif
        </div>

        {{-- ================= RIGHT LIST ================= --}}
   <div class="col-lg-12">
    <div class="card">
        <div class="card-body">

            <h5 class="mb-3">Existing Micro Pages</h5>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th style="width: 60px;">#</th>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>CTA Key</th>
                            <th style="width: 160px;">Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pageSections as $index => $ps)
                            @php
                                $c = $ps->section_content ?? [];
                            @endphp

                            <tr>
                                <td>{{ $index + 1 }}</td>

                                <td>
                                    <strong>{{ $c['title'] ?? '-' }}</strong>
                                </td>

                                <td>
                                    <span class="text-muted">
                                        {{ $c['slug'] ?? '-' }}
                                    </span>
                                </td>

                                <td>
                                    {{ $c['cta_key'] ?? '-' }}
                                </td>

                                <td>
                                    <div class="d-flex gap-2">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-warning"
                                            wire:click="editPageSection({{ $ps->ps_id }})">
                                            Edit
                                        </button>

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-danger"
                                            wire:click="deletePageSection({{ $ps->ps_id }})"
                                            onclick="return confirm('Are you sure you want to delete this micro page?')">
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    No micro pages added yet.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>


    {{-- </div> --}}
</div>

<script>
document.addEventListener('trix-change', function (e) {
    let input = e.target.inputElement;
    let path = input?.dataset?.path;
    if (path) {
        @this.set(path, e.target.innerHTML);
    }
});
</script>
