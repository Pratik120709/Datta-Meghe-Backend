<div
    class="content"
    x-data="{
        open: @entangle('showForm'),
        quill: null,

        initQuill() {
            if (this.quill) return;

            this.quill = new Quill(this.$refs.editor, {
                theme: 'snow',
                placeholder: 'Enter meta description...',
                modules: {
                    toolbar: [
                        ['bold', 'italic', 'underline'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['link'],
                        ['clean']
                    ]
                }
            });

            // 🔁 Livewire → Quill (Edit case)
            this.$watch('$wire.meta_description', value => {
                if (this.quill && value !== this.quill.root.innerHTML) {
                    this.quill.root.innerHTML = value ?? '';
                }
            });

            // 🔁 Quill → Livewire (Typing case)
            this.quill.on('text-change', () => {
                @this.set('meta_description', this.quill.root.innerHTML);
            });
        }
    }"
    x-init="
        $watch('open', value => {
            if (value) {
                setTimeout(() => initQuill(), 200);
            }
        })
    "
>

    <!-- ================= LIST ================= -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Institute Pages</h5>

            <button class="btn btn-primary" wire:click="openForm">
                + Add Institute
            </button>
        </div>

        <div class="card-body">
            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Slug</th>
                        <th>Type</th>
                        <th>Status</th>
                        <th width="240">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($pages as $page)
                        <tr>
                            <td>{{ $page->id }}</td>
                            <td>{{ $page->page_title }}</td>
                            <td>{{ $page->slug }}</td>
                            <td>{{ $page->page_type }}</td>
                            <td>
                                <span class="badge {{ $page->status ? 'bg-success' : 'bg-danger' }}">
                                    {{ $page->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <button wire:click="edit({{ $page->id }})"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </button>

                                <button wire:click="delete({{ $page->id }})"
                                    class="btn btn-sm btn-danger">
                                    Delete
                                </button>

                                <a href="{{ route('super.page.sections', $page->id) }}"
                                    class="btn btn-sm btn-primary">
                                    Sections
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No records found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= OVERLAY ================= -->
    <div
        x-show="open"
        x-transition.opacity
        class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"
        style="z-index:1040"
        @click="open = false"
    ></div>

    <!-- ================= RIGHT DRAWER ================= -->
    <div
        x-show="open"
        x-transition:enter="transition transform duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform duration-300"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="position-fixed top-0 end-0 bg-white shadow"
        style="width:420px; height:100vh; z-index:1050;"
    >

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
                    <label class="form-label">Institute Name</label>
                    <input type="text" class="form-control"
                        wire:model.defer="page_title">
                </div>

                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <select class="form-control" wire:model.defer="page_type">
                        <option value="">Select</option>
                        <option value="institute">Institute</option>
                        <option value="non_institute">Non Institute</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Meta Title</label>
                    <input type="text" class="form-control"
                        wire:model.defer="meta_title">
                </div>

                <!-- ✅ QUILL EDITOR -->
                <div class="mb-3">
                    <label class="form-label">Meta Description</label>
                    <div wire:ignore>
                        <div x-ref="editor" style="height:150px;"></div>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Status</label>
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
