<div>
    <hr>

    <h4 class="mt-4">Created Sections</h4>

    <table class="table table-bordered mt-2">
        <thead>
            <tr>
                <th>#</th>
                <th>Section Key</th>
                <th>Status</th>
                <th width="400">Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sectionsList as $index => $sec)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $sec->section_key }}</td>
                    <td>{{ $sec->status ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <button class="btn btn-sm btn-warning" wire:click="editSection({{ $sec->ps_id }})">
                            Edit
                        </button>

                        <button class="btn btn-sm btn-danger" wire:click="deleteSection({{ $sec->ps_id }})">
                            Delete
                        </button>
                      <a href="{{ route('super.micro.pages', $sec->ps_id) }}"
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
