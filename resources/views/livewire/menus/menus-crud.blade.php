<div x-data="{ open: @entangle('showForm') }">

    <!-- ================= LIST ================= -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Menus</h5>

            <button class="btn btn-primary" wire:click="openForm">
                + Add Menu
            </button>
        </div>

        <div class="card-body">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <table class="table table-bordered align-middle">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Bar</th>
                        <th>Position</th>
                        <th>Sort</th>
                        <th width="200">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($menus as $menu)
                        <tr>
                            <td>{{ $menu->id }}</td>
                            <td>{{ $menu->title }}</td>
                            <td>{{ $menu->bar_type }}</td>
                            <td>{{ $menu->position }}</td>
                            <td>{{ $menu->sort_order }}</td>
                            <td>
                                <button wire:click="edit({{ $menu->id }})"
                                    class="btn btn-sm btn-warning">Edit</button>

                                <button wire:click="delete({{ $menu->id }})"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Delete this menu?')">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No menus found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- ================= OVERLAY ================= -->
    <div x-show="open"
        x-transition.opacity
        class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"
        style="z-index:1040"
        @click="open = false">
    </div>

    <!-- ================= RIGHT DRAWER ================= -->
    <div x-show="open"
        x-transition:enter="transition transform duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform duration-300"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="position-fixed top-0 end-0 bg-white shadow"
        style="width:420px; height:100vh; z-index:1050;">

        <div class="d-flex justify-content-between align-items-center p-3 border-bottom">
            <h5>{{ $menu_id ? 'Edit Menu' : 'Add Menu' }}</h5>
            <button wire:click="closeForm" class="btn-close"></button>
        </div>

        <div class="p-3 overflow-auto" style="height: calc(100vh - 60px)">
            <form wire:submit.prevent="{{ $menu_id ? 'update' : 'store' }}">

                <div class="mb-3">
                    <label>Menu Title</label>
                    <input type="text" class="form-control" wire:model.defer="title">
                </div>

                <div class="mb-3">
                    <label>Bar Type</label>
                    <select class="form-control" wire:model.defer="bar_type">
                        <option value="">Select</option>
                        <option value="Header">Header</option>
                        <option value="Footer">Footer</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Link Type</label>
                    <select class="form-control" wire:model.defer="link_type">
                        <option value="page">Page</option>
                        <option value="custom">Custom URL</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Custom URL</label>
                    <input type="text" class="form-control" wire:model.defer="custom_url">
                </div>

                <div class="mb-3">
                    <label>Position</label>
                    <select class="form-control" wire:model.defer="position">
                        <option value="Top">Top</option>
                        <option value="Main">Main</option>
                        <option value="Footer">Footer</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>Sort Order</label>
                    <input type="number" class="form-control" wire:model.defer="sort_order">
                </div>

                <button class="btn btn-success w-100">
                    {{ $menu_id ? 'Update Menu' : 'Save Menu' }}
                </button>

            </form>
        </div>
    </div>

</div>

