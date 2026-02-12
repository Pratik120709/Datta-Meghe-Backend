<div class="content" x-data="{ open: @entangle('showForm') }">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0"><b>Add Bulletins And Announcements</b></h4>

            <button class="btn btn-warning rounded-pill" wire:click="openForm">
                + Add Data
            </button>
        </div>
        <div class="row px-3">
            <div class="col-4">
                {{-- TYPE --}}
                <select class="form-select" wire:model="tempType">
                    <option value="">All Types</option>
                    <option value="announcements">Announcements</option>
                    <option value="bulletins">Bulletins</option>
                </select>
            </div>
            <div class="col-4">
                {{-- CATEGORY FILTER --}}
                <select class="form-select" wire:model="tempCategory">
                    <option value="">All Categories</option>

                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}">
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-4">
                {{-- APPLY --}}
                <button wire:click="applyFilter" class="btn btn-dark rounded-pill">
                    Apply
                </button>

                {{-- RESET --}}
                <button wire:click="resetFilter" class="btn btn-light rounded-pill">
                    Reset
                </button>
            </div>




        </div>



        <div class="card-body">
            <table class="table table-bordered align-middle table-hover table-striped">
                <thead class="table-warning">
                    <tr>
                        <th>Type</th>
                        <th>Category</th>
                        <th>Title</th>
                        <th>Date</th>
                        <th>PDF</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($records as $row)
                        <tr>
                            <td>{{ $row->page_type }}</td>
                            <td>{{ $row->category?->name }}</td>

                            <td>{{ $row->title }}</td>
                            <td>{{ $row->date }}</td>
                            <td>
                                @if ($row->pdf)
                                    <a href="{{ asset('storage/' . $row->pdf) }}" target="_blank">View</a>
                                @endif
                            </td>
                            <td>
                                {{-- <button wire:click="edit({{ $row->id }})">Edit</button>
                                <button wire:click="delete({{ $row->id }})">Delete</button> --}}

                                <button wire:click="edit({{ $row->id }})"
                                    class="btn btn-icon btn-sm border shadow-sm me-1" data-bs-toggle="tooltip"
                                    title="Edit">
                                    <i class="mdi mdi-pencil-outline fs-14 text-primary"></i>
                                </button>

                                <button type="button" class="btn btn-icon btn-sm border shadow-sm"
                                    onclick="confirmDeleteGlobal({
                                        id: {{ $row->id }},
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
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{-- <ul class="mb-0"> --}}
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                    {{-- </ul> --}}
                </div>
            @endif


            <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}" enctype="multipart/form-data">


                <div class="mb-3">
                    <label>Type</label>
                    <select class="form-control" wire:model="page_type">
                        <option value="">Select Type</option>
                        <option value="announcements">Announcements</option>
                        <option value="bulletins">Bulletins</option>
                    </select>
                </div>

                {{-- <div class="mb-3">
                    <label>category</label>
                    <select class="form-control" wire:model="category">
                        <option value="">Select category</option>
                        <option value="News">News</option>
                        <option value="Events">Events</option>
                        <option value="Career">Career</option>
                        <option value="Admissions_25-26">Admissions 2025-26</option>
                        <option value="University">University</option>
                        <option value="Examination">Examination</option>
                        <option value="Result">Result</option>
                    </select>
                   
                </div> --}}

                <div class="mb-3">
                    <label>Category</label>
                    <select class="form-control @error('category') is-invalid @enderror" wire:model="category">
                        <option value="">Select category</option>

                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">
                                {{ $cat->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>


                {{-- REPEATABLE ROWS --}}
                @foreach ($rows as $index => $row)
                    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">

                        {{-- REMOVE --}}
                        @if (count($rows) > 1)
                            <button type="button" wire:click="removeRow({{ $index }})"
                                class="justify-content-right">
                                ❌
                            </button>
                        @endif

                        <input type="text" class="form-control mb-2" wire:model="rows.{{ $index }}.title"
                            placeholder="PDF Title">
                        {{-- @error('rows.' . $index . '.title')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}

                        <input type="file" class="form-control mb-2" wire:model="rows.{{ $index }}.pdf">
                        @if (!empty($row['existing_pdf']))
                            <small class="text-success">
                                Existing PDF: {{ basename($row['existing_pdf']) }}
                            </small>
                        @endif
                        {{-- @error('rows.' . $index . '.pdf')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}


                        {{-- <input type="date" class="form-control mb-2" wire:model="rows.{{ $index }}.date"> --}}
                        <input type="date" class="form-control mb-2" wire:model="rows.{{ $index }}.date">
                        {{-- @error('rows.' . $index . '.date')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror --}}


                        <select class="form-control mb-2" wire:model="rows.{{ $index }}.page_id">
                            <option value="">Select Page</option>
                            @foreach ($pages as $page)
                                <option value="{{ $page->id }}">{{ $page->page_title }}</option>
                            @endforeach
                        </select>



                    </div>
                @endforeach

                {{-- ADD ROW --}}
                <button type="button" wire:click="addRow">
                    ➕ Add More PDF
                </button>

                <br><br>


                <button type="submit" class="btn btn-success w-100">
                    {{ $isEdit ? 'Update' : 'Save' }}
                </button>

            </form>

        </div>

    </div>

</div>
