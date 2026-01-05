<div class="content">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Institute Pages</h5>

            <button class="btn btn-primary" wire:click="openForm">
                + Add Institute
            </button>
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($pages as $page)
                        <tr>
                            <td>{{ $page->id }}</td>
                            <td>{{ $page->page_title }}</td>
                            <td>{{ $page->slug }}</td>
                            <td>{{ $page->page_type }}</td>
                            <td>{{ $page->status ? 'Active' : 'Inactive' }}</td>
                            <td>
                                <button wire:click="edit({{ $page->id }})"
                                    class="btn btn-sm btn-warning">Edit</button>
                                <button wire:click="delete({{ $page->id }})"
                                    class="btn btn-sm btn-danger">Delete</button>
                                @php
                                    $route =
                                        auth()->user()->role === 'super_admin'
                                            ? 'super.page.sections'
                                            : 'admin.page.sections';
                                @endphp

                                <a href="{{ route($route, $page->id) }}" class="btn btn-primary">
                                    Add Sections
                                </a>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>



        {{-- Right Side Drawer --}}

        <div class="drawer-header">
            <h5>{{ $page_id ? 'Edit Institute' : 'Add Institute' }}</h5>
            <button wire:click="closeForm" class="btn-close"></button>
        </div>

        <div class="drawer-body">
            <form wire:submit.prevent="{{ $page_id ? 'update' : 'store' }}">

                <div class="mb-3">
                    <label>Institute Name</label>
                    <input type="text" class="form-control" wire:model="page_title">
                </div>

                <div class="mb-3">
                    <label>Type</label>
                    <select class="form-control" wire:model="page_type">
                        <option value="">Select</option>
                        <option value="institute">Institute</option>
                        <option value="non_institute">Non Institute</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Meta Title</label>
                    <input type="text" class="form-control" wire:model="meta_title">
                </div>

                <div class="mb-3">
                    <label>Meta Description</label>
                    <textarea class="form-control" wire:model="meta_description"></textarea>
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select class="form-control" wire:model="status">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>

                <button class="btn btn-success w-100">
                    {{ $page_id ? 'Update' : 'Save' }}
                </button>
            </form>
        </div>

    </div>

</div>
