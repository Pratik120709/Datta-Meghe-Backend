<div>
    <hr>

    <h4 class="mt-4">Created Sections</h4>

   <table class="table table-bordered mt-2">
    <thead>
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

                <td>
                    {{ ucfirst(str_replace('_',' ', $section->section_key)) }}
                </td>

                <td>
                    {{ $section->sort_order }}
                </td>

                <td>
                    <button
                        class="btn btn-sm btn-outline-secondary"
                        wire:click="moveUp({{ $section->ps_id }})">
                        ↑
                    </button>

                    <button
                        class="btn btn-sm btn-outline-secondary"
                        wire:click="moveDown({{ $section->ps_id }})">
                        ↓
                    </button>
                      <button class="btn btn-sm btn-warning" wire:click="editSection({{ $section->ps_id }})">
                            Edit
                        </button>

                        <button class="btn btn-sm btn-danger" wire:click="deleteSection({{ $section->ps_id }})">
                            Delete
                        </button>
                      <a href="{{ route('super.micro.pages', $section->ps_id) }}"
                        class="btn btn-sm btn-info">
                            Micro Pages
                        </a>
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
