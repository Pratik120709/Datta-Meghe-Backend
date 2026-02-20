<div x-data="{ open: @entangle('showForm') }">

    <!-- ================= LIST ================= -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><b>Menus</b></h4>
            <button class="btn btn-warning rounded-pill" wire:click="openForm">
                + Add Menu
            </button>
        </div>

        <div class="card-body">
            @if (session()->has('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            <div class="card mb-3">
                <div class="card-body">
                    <div class="row g-2">

                        <div class="col-md-3">
                            <select class="form-select" wire:model.defer="barTypeTemp">
                                <option value="">All Bar Types</option>
                                <option value="header">Header</option>
                                <option value="footer">Footer</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select class="form-select" wire:model.defer="positionTemp">
                                <option value="">All Positions</option>
                                <option value="top">Top</option>
                                <option value="main">Main</option>
                                <option value="footer">Footer</option>
                                <option value="bottom">Bottom</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <select class="form-select" wire:model.defer="parentMenuTemp">
                                <option value="">All Menus</option>
                                <option value="none">Normal Menu</option>
                                <option value="academics">Academics</option>
                                <option value="admission">Admission</option>
                                <option value="programs">Programs</option>
                                <option value="college">College</option>
                                <option value="important_links">Important Links</option>
                            </select>
                        </div>

                        <div class="col-md-3 d-flex gap-2">
                            <button type="button" class="btn btn-dark rounded-pill" wire:click="applyFilters">
                                Apply
                            </button>

                            <button type="button" class="btn btn-light rounded-pill" wire:click="resetFilters">
                                Reset
                            </button>
                        </div>

                    </div>
                </div>
            </div>




            <table class="table table-bordered align-middle table-hover table-striped">
                <thead class="table-warning">
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Bar Type</th>
                        <th>Position</th>
                        <th>Link Type</th>
                        <th>Order Sort</th>
                        <th>parent Menu</th>
                        <th width="200">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($menus as $menu)
                        <tr>
                            <td>{{ $menu->id }}</td>
                            <td>{{ $menu->title }}</td>
                            <td>
                                <span
                                    class=" 
                                        @if ($menu->bar_type == 'Header') badge bg-warning-subtle text-warning
                                        @elseif($menu->bar_type == 'Footer')
                                            badge bg-info-subtle text-info
                                        @else
                                            bg-secondary @endif">
                                    {{ ucfirst($menu->bar_type) }}
                                </span>
                            </td>

                            <td>
                                <span
                                    class=" 
                                            @if ($menu->position == 'Top') badge bg-light-subtle text-dark
                                            @elseif($menu->position == 'Main')
                                               badge bg-info-subtle text-info
                                            @elseif($menu->position == 'Footer')
                                               badge bg-secondary-subtle text-secondary
                                            @elseif($menu->position == 'Bottom')
                                              badge bg-warning-subtle text-warning
                                            @else
                                                bg-info @endif
                                        ">
                                    {{ ucfirst($menu->position) }}
                                </span>
                            </td>

                            <td>{{ ucfirst($menu->link_type) }}</td>
                            <td>{{ $menu->sort_order }}</td>
                            <td>
                                <span class="badge bg-dark-subtle text-dark">
                                    {{ ucfirst($menu->parent_menu) }}
                                </span>
                            </td>
                            <td>
                                <button wire:click="edit({{ $menu->id }})"
                                    class="btn btn-icon btn-sm border shadow-sm me-1" data-bs-toggle="tooltip"
                                    title="Edit">
                                    <i class="mdi mdi-pencil-outline fs-14 text-primary"></i>
                                </button>

                                <button type="button" class="btn btn-icon btn-sm border shadow-sm"
                                    onclick="confirmDeleteGlobal({
                                        id: {{ $menu->id }},
                                        componentId: @this.__instance.id,
                                        method: 'delete',
                                        title: 'Delete Menu?',
                                        text: 'This menu will be permanently deleted.'
                                    })">
                                    <i class="mdi mdi-delete fs-14 text-danger"></i>
                                </button>
                            </td>
                        </tr>
                        {{-- @empty
                        <tr>
                            <td colspan="8" class="text-center">No menus found</td>
                        </tr> --}}
                    @endforeach
                </tbody>
            </table>
            <div class="mt-3">
                {{ $menus->links() }}
            </div>

        </div>
    </div>

    <!-- ================= OVERLAY ================= -->
    <div x-show="open" x-transition.opacity class="position-fixed top-0 start-0 w-100 h-100 bg-dark bg-opacity-50"
        style="z-index:1040" @click="open = false">
    </div>

    <!-- ================= RIGHT DRAWER ================= -->
    <div x-show="open" x-transition:enter="transition transform duration-300"
        x-transition:enter-start="translate-x-full" x-transition:enter-end="translate-x-0"
        x-transition:leave="transition transform duration-300" x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full" class="position-fixed top-0 end-0 bg-white shadow"
        style="width:500px; height:100vh; z-index:1050; overflow-y: auto;">

        <div class="d-flex justify-content-between align-items-center p-3 border-bottom sticky-top bg-white">
            <h5>{{ $menu_id ? 'Edit Menu' : 'Add Menu' }}</h5>
            <button wire:click="closeForm" class="btn-close"></button>
        </div>

        <div class="p-3">
            <form wire:submit.prevent="{{ $menu_id ? 'update' : 'store' }}">

                <div class="row">
                    <!-- Basic Information -->
                    <div class="col-12 mb-3">
                        <label class="form-label">Menu Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="Enter Title" wire:model="title">
                        @error('title')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Bar Type <span class="text-danger">*</span></label>
                        <select class="form-select" wire:model="bar_type">
                            <option value="Header">Header</option>
                            <option value="Footer">Footer</option>
                        </select>
                        @error('bar_type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Position <span class="text-danger">*</span></label>
                        <select class="form-select" wire:model="position">
                            <option value="Top">Top</option>
                            <option value="Main">Main</option>
                            <option value="Footer">Footer</option>
                            <option value="Bottom">Bottom</option>
                            <option value="Logo">Main Logo</option>
                        </select>
                        @error('position')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Parent Menu</label>
                        <select class="form-select" wire:model="parent_menu">
                            <option value="none">None </option>
                            <option value="admission">Admission</option>
                            <option value="academics">Academics</option>
                            <option value="programs">Programs</option>
                            <option value="college">College</option>
                            <option value="important_links">Important Links</option>
                            <option value="contact">Contact</option>
                            <option value="email">Email</option>
                            <option value="T&C">Terms & Conditions</option>
                        </select>
                    </div>


                    <div class="col-md-6 mb-3">
                        <label class="form-label">Campus Type</label>
                        <select class="form-select" wire:model="campus_type">
                            <option value="Main">Main</option>
                            <option value="OFF">Off</option>
                            <option value="None">None</option>
                        </select>
                    </div>

                    <!-- Link Type Section -->
                    <div class="col-12 mb-3">
                        <label class="form-label">Link Type <span class="text-danger">*</span></label>
                        <select class="form-select" wire:model="link_type">
                            <option value="none">None</option>
                            <option value="page">Page</option>
                            <option value="section">Section</option>
                            <option value="custom">Custom URL</option>
                            <option value="micro_page">Micro Page</option>
                            <option value="subpages">Programs</option>
                        </select>
                        @error('link_type')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    @if ($link_type == 'page')
                        <div class="col-12 mb-3">
                            <label class="form-label">Select Page <span class="text-danger">*</span></label>
                            <select class="form-select" wire:model="page_id">
                                <option value="">Select Page</option>
                                @foreach ($pages as $page)
                                    <option value="{{ $page->id }}">{{ $page->page_title }}</option>
                                @endforeach
                            </select>
                            @error('page_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    @endif

                    @if ($link_type == 'section')
                        <div class="col-12 mb-3">
                            <label class="form-label">Section ID <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" wire:model="section_id"
                                placeholder="e.g., announcements">
                            @error('section_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    @endif

                    @if ($link_type == 'custom')
                        <div class="col-12 mb-3">
                            <label class="form-label">Custom URL <span class="text-danger">*</span></label>
                            <input type="url" class="form-control" wire:model="custom_url"
                                placeholder="https://example.com">
                            @error('custom_url')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    @endif

                    @if ($link_type === 'micro_page')
                        <div class="col-12 mb-3">
                            <label class="form-label">Select Micro Page <span class="text-danger">*</span></label>

                            <select class="form-select" wire:model.live="micro_page_id">
                                <option value="">Select Micro Page</option>
                                @foreach ($microPages as $page)
                                    <option value="{{ $page->id }}">
                                        {{ $page->page_title }}
                                    </option>
                                @endforeach
                            </select>

                            @error('micro_page_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    @endif

                    @if ($link_type === 'subpages')
                        <div class="col-12 mb-3">
                            <label class="form-label">Select Sub Page <span class="text-danger">*</span></label>

                            <select class="form-select" wire:model.live="page_id">
                                <option value="">Select programs Page</option>
                                @foreach ($subPages as $page)
                                    <option value="{{ $page->id }}">
                                        {{ $page->page_title }}
                                    </option>
                                @endforeach
                            </select>

                            @error('subpages_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    @endif


                    <!-- Media Uploads -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Icon</label>
                        <input type="file" class="form-control" wire:model="icon_file" accept="image/*">

                        @if ($icon_file)
                            <div class="mt-2">
                                <img src="{{ $icon_file->temporaryUrl() }}"
                                    class="img-fluid rounded border"
                                    style="max-height:80px;">
                            </div>
                        @elseif ($icon)
                            <div class="mt-2">
                                <img src="{{ asset('storage/'.$icon) }}"
                                    class="img-fluid rounded border"
                                    style="max-height:80px;">
                            </div>
                        @endif

                        @error('icon_file')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>



                    <div class="col-md-6 mb-3">
                        <label class="form-label">Image</label>
                        <input type="file" class="form-control" wire:model="image_file" accept="image/*">

                        {{-- New Upload Preview --}}
                        @if ($image_file)
                            <div class="mt-2">
                                <img src="{{ $image_file->temporaryUrl() }}"
                                    class="img-fluid rounded border"
                                    style="max-height:120px;">
                            </div>
                        @elseif ($image)
                            {{-- Edit Mode Existing Image --}}
                            <div class="mt-2">
                                <img src="{{ asset('storage/'.$image) }}"
                                    class="img-fluid rounded border"
                                    style="max-height:120px;">
                            </div>
                        @endif

                        @error('image_file')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- Additional Fields -->
                    <div class="col-12 mb-3">
                        <label class="form-label">Description</label>
                        <textarea class="form-control" wire:model="description" rows="2"></textarea>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Sort Order *</label>
                        {{-- <input type="number" class="form-control" wire:model="sort_order" min="0"> --}}
                        <input type="number" class="form-control" wire:model="sort_order" placeholder="Auto"
                            min="0">

                        @error('sort_order')
                            <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- @if ($bar_type == 'footer') --}}
                    <div class="col-12 mb-3">
                        <label class="form-label">Column Position</label>
                        <select class="form-select" wire:model="column_position">
                            <option value="">Select Column</option>
                            <option value="COL1">Column 1</option>
                            <option value="COL2">Column 2</option>
                            <option value="COL3">Column 3</option>
                            <option value="COL4">Column 4</option>
                            <option value="bottom">Bottom</option>
                        </select>
                    </div>
                    {{-- @endif --}}
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">
                        {{ $menu_id ? 'Update Menu' : 'Save Menu' }}
                    </button>
                    <button type="button" class="btn btn-secondary" wire:click="closeForm">
                        Cancel
                    </button>
                </div>

            </form>
        </div>
    </div>

</div>

@push('styles')
    <style>
        .position-fixed {
            position: fixed;
        }

        .top-0 {
            top: 0;
        }

        .start-0 {
            left: 0;
        }

        .end-0 {
            right: 0;
        }

        .z-index-1040 {
            z-index: 1040;
        }

        .z-index-1050 {
            z-index: 1050;
        }

        .bg-opacity-50 {
            --bs-bg-opacity: 0.5;
        }

        .overflow-auto {
            overflow: auto;
        }
    </style>
@endpush
