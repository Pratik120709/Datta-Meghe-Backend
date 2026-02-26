<div>
    <hr>

    <h4 class="mt-4">Created Sections</h4>

    <table class="table table-bordered align-middle table-hover table-striped">
        <thead class="table-warning">
            <tr>
                <th>#</th>
                <th>Section Key</th>
                <th>Order</th>
                <th width="500">Action</th>
            </tr>
        </thead>

        <tbody>
            @forelse($sections as $index => $section)
                <tr>
                    <td>{{ $index + 1 }}</td>

                    <td class="text-dark">
                       <b> {{ ucfirst(str_replace('_', ' ', $section->section_key)) }}</b>
                    </td>

                    <td>
                        {{ $section->sort_order }}
                    </td>

                    <td>
                        <div class="d-flex align-items-center gap-2">

                            {{-- Move Up / Down --}}
                            <div class="d-flex flex-column gap-1">
                                <button class="btn btn-light btn-sm border rounded-2 shadow-sm"
                                    wire:click="moveUp({{ $section->ps_id }})" title="Move Up">
                                    ↑
                                </button>
                                <button class="btn btn-light btn-sm border rounded-2 shadow-sm"
                                    wire:click="moveDown({{ $section->ps_id }})" title="Move Down">
                                    ↓
                                </button>
                            </div>

                            {{-- Divider --}}
                            <div class="vr"></div>

                            {{-- Actions --}}
                            <div class="d-flex align-items-center gap-1">

                                <button wire:click="editSection({{ $section->ps_id }})"
                                    class="btn btn-icon btn-sm border shadow-sm" data-bs-toggle="tooltip"
                                    title="Edit">
                                    <i class="mdi mdi-pencil-outline fs-14 text-primary"></i>
                                </button>

                                <button type="button" class="btn btn-icon btn-sm border shadow-sm" title="Delete"
                                    onclick="confirmDeleteGlobal({
                                        id: {{ $section->ps_id }},
                                        componentId: @this.__instance.id,
                                        method: 'delete',
                                        title: 'Delete Section?',
                                        text: 'This section will be permanently deleted.'
                                    })">
                                    <i class="mdi mdi-delete fs-14 text-danger"></i>
                                </button>

                                {{-- <a href="{{ route('super.micro.pages', $section->ps_id) }}"
                                    class="btn btn-sm btn-outline-info">
                                    <i class="mdi mdi-file-multiple-outline fs-14"></i>
                                    <small>Micro Pages</small>
                                </a> --}}

                            </div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center">
                        No sections added yet
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</div>
