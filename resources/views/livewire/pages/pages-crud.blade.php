<div class="content" x-data="{ open: @entangle('showForm') }">

    <div class="card mt-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Institute Pages</h5>

            <button  class="btn btn-warning rounded-pill" wire:click="openForm">
                + Add Institute
            </button>
        </div>

        <div class="card-body">
             @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
                <table class="table table-bordered align-middle table-hover table-striped">
                <thead class="table-warning">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Code</th>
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
                            <td>{{ $page->page_title_code }}</td>
                            <td>{{ $page->slug }}</td>
                            <td>{{ $page->page_type }}</td>
                            <td>{{ $page->status ? 'Active' : 'Inactive' }}</td>
                            <td>
                                <button wire:click="edit({{ $page->id }})"
                                    class="btn btn-icon btn-sm border shadow-sm me-1" data-bs-toggle="tooltip"
                                    title="Edit">
                                    <i class="mdi mdi-pencil-outline fs-14 text-primary"></i>
                                </button>


                                {{-- <button wire:click="delete({{ $page->id }})"
                                    class="btn btn-icon btn-sm border shadow-sm" data-bs-toggle="tooltip"
                                    title="Delete">
                                    <i class="mdi mdi-delete fs-14 text-danger"></i>
                                </button> --}}

                                 <button type="button" class="btn btn-icon btn-sm border shadow-sm"
                                    onclick="confirmDeleteGlobal({
                                        id: {{ $page->id }},
                                        componentId: @this.__instance.id,
                                        method: 'delete',
                                        title: 'Delete page?',
                                        text: 'This page will be permanently deleted.'
                                    })">
                                    <i class="mdi mdi-delete fs-14 text-danger"></i>
                                </button>




                                <a href="{{ route('super.page.sections', $page->id) }}"  class="btn btn-warning rounded p-1 mx-2">
                                    <small> Add Sections</small>
                                </a>
                      


                            </td>
                        </tr>
                    @endforeach
                </tbody> 
            </table>
             {{-- <div class="mt-3">
                {{ $pages->links() }}
            </div> --}}
        </div>
    </div>

    <!-- ================= Overlay ================= -->
    <div x-show="open" x-transition.opacity class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"
        style="z-index:1040" @click="open = false"></div>

    <!-- ================= Right Drawer ================= -->
    <div x-show="open" x-transition:enter="transition transform duration-300"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform duration-300" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full" class="position-fixed top-0 end-0 bg-white shadow"
        style="width:420px; height:100vh; z-index:1050;">

        <!-- Drawer Header -->
        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <h5 class="mb-0">
                {{ $page_id ? 'Edit Institute' : 'Add Institute' }}
            </h5>

            <button wire:click="closeForm" class="btn-close"></button>
        </div>

        <!-- Drawer Body -->
        <div class="p-3 overflow-auto" style="height: calc(100vh - 60px)">
            <form wire:submit.prevent="{{ $page_id ? 'update' : 'store' }}">

                <div class="mb-3">
                    <label>Institute Name</label>
                    <input type="text" class="form-control" wire:model.defer="page_title">
                </div>
                <div class="mb-3">
                    <label>Institute Code</label>
                    <input type="text" class="form-control" wire:model.defer="page_title_code">
                </div>

                <div class="mb-3">
                    <label>Type</label>
                    <select class="form-control" wire:model.defer="page_type">
                        <option value="">Select</option>
                        <option value="institute">Institute</option>
                        <option value="non_institute">Non Institute</option>
                        <option value="independent_pages">Independent Pages</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Meta Title</label>
                    <input type="text" class="form-control" wire:model.defer="meta_title">
                </div>

                <div class="mb-3">
                    <label>Meta Keyword</label>
                    <input type="text" class="form-control" wire:model.defer="meta_keywords">
                </div>

                <div class="mb-3">
                    <label>Meta Description</label>
                    <textarea class="form-control" wire:model.defer="meta_description"></textarea>
                </div>

                <div class="mb-3">
                    <label>Status</label>
                    <select class="form-control" wire:model.defer="status">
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
