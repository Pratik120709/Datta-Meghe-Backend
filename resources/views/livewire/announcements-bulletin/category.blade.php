<div class="content" x-data="{ open: @entangle('showForm') }">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><b>Add Bulletins And Announcements Category</b></h4>

            <button class="btn btn-warning rounded-pill" wire:click="openForm">
                + Add Data
            </button>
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
                <button wire:click="closeForm" class="btn-close"></button>
            </div>

            <!-- Drawer Body -->
            <div class="p-3 overflow-auto" style="height: calc(100vh - 60px)">
                @if (session()->has('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <div class="card mb-3">
                    <div class="card-body">
                        <input type="text" class="form-control @error('name') is-invalid @enderror"
                            placeholder="Category name" wire:model.defer="name">

                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror

                        <div class="mt-2">
                            <button class="btn btn-primary" wire:click="{{ $isEdit ? 'update' : 'save' }}">
                                {{ $isEdit ? 'Update' : 'Add' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

        </div>
        <div class="card-body">
           <table class="table table-bordered align-middle table-hover table-striped">
                <thead class="table-warning">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($categories as $cat)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $cat->name }}</td>
                            <td>
                                <span class="badge {{ $cat->status ? 'bg-success' : 'bg-danger' }}">
                                    {{ $cat->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>


                                <button wire:click="edit({{ $cat->id }})"
                                    class="btn btn-icon btn-sm border shadow-sm me-1" data-bs-toggle="tooltip"
                                    title="Edit">
                                    <i class="mdi mdi-pencil-outline fs-14 text-primary"></i>
                                </button>
                                {{-- <div x-show="open" x-transition.opacity
                                    class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"
                                    style="z-index:1040" @click="$wire.closeForm()">
                                </div> --}}


                                <button type="button" class="btn btn-icon btn-sm border shadow-sm"
                                    onclick="confirmDeleteGlobal({
                                        id: {{ $cat->id }},
                                        componentId: @this.__instance.id,
                                        method: 'delete',
                                        title: 'Delete ?',
                                        text: 'This Data will be permanently deleted.'
                                    })">
                                    <i class="mdi mdi-delete fs-14 text-danger"></i>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>
</div>
