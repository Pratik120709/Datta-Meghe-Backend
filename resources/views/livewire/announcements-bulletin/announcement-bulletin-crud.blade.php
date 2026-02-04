<div class="content" x-data="{ open: @entangle('showForm') }">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Institute Pages</h5>

            <button class="btn btn-primary" wire:click="openForm">
                + Add Institute
            </button>
        </div>
        <div style="margin-bottom:15px; display:flex; gap:10px; align-items:center;">

            {{-- TYPE --}}
            <select wire:model="tempType">
                <option value="">All Types</option>
                <option value="announcements">Announcements</option>
                <option value="bulletins">Bulletins</option>
            </select>

            {{-- CATEGORY --}}
            <select wire:model="tempCategory">
                <option value="">All Categories</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat }}">{{ $cat }}</option>
                @endforeach
            </select>

            {{-- APPLY --}}
            <button wire:click="applyFilter">
                Apply
            </button>

            {{-- RESET --}}
            <button wire:click="resetFilter">
                Reset
            </button>

        </div>



        <div class="card-body">
            <table class="table table-bordered">
                <thead>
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
                            <td>{{ $row->category }}</td>
                            <td>{{ $row->title }}</td>
                            <td>{{ $row->date }}</td>
                            <td>
                                @if ($row->pdf)
                                    <a href="{{ asset('storage/' . $row->pdf) }}" target="_blank">View</a>
                                @endif
                            </td>
                            <td>
                                <button wire:click="edit({{ $row->id }})">Edit</button>
                                <button wire:click="delete({{ $row->id }})">Delete</button>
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
            {{-- <h5 class="mb-0">
                {{ $isEdit ? 'Edit announcements' : 'Add announcements' }}
            </h5> --}}

            <button wire:click="closeForm" class="btn-close"></button>
        </div>

        <!-- Drawer Body -->
        <div class="p-3 overflow-auto" style="height: calc(100vh - 60px)">
            
                <form wire:submit.prevent="{{ $isEdit ? 'update' : 'save' }}" enctype="multipart/form-data">


                <div class="mb-3">
                    <label>Type</label>
                    <select class="form-control" wire:model="page_type">
                        <option value="">Select Type</option>
                        <option value="announcements">Announcements</option>
                        <option value="bulletins">Bulletins</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label>category</label>
                    <select class="form-control" wire:model="category">
                        <option value="">Select category</option>
                        <option value="news">News</option>
                        <option value="events">Events</option>
                        <option value="career">Career</option>
                        <option value="admissions_25-26">Admissions 2025-26</option>
                        <option value="university">University</option>
                        <option value="examination">Examination</option>
                        <option value="result">Result</option>
                    </select>
                </div>

                {{-- <div class="mb-3">
                    <label>Pdf Title</label>
                    <input type="text" class="form-control" wire:model="title" placeholder="Title">
                </div>
                <div class="mb-3">
                    <label>Publish Date</label>
                    <input type="date" class="form-control" wire:model.defer="date">
                </div>


                <div class="mb-3">
                    <label>Pdf File</label>
                    <input type="file" class="form-control" wire:model.defer="pdf">
                </div>

                <div class="mb-3">
                    <label>Collage</label>

                    <select class="form-control" wire:model="page_id">
                        <option value="">Select Page</option>
                        @foreach ($pages as $page)
                            <option value="{{ $page->id }}">{{ $page->page_title }}</option>
                        @endforeach
                    </select>
                </div> --}}

                {{-- REPEATABLE ROWS --}}
                @foreach ($rows as $index => $row)
                    <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">

                         {{-- REMOVE --}}
                        @if (count($rows) > 1)
                            <button type="button" wire:click="removeRow({{ $index }})" class="justify-content-right">
                                ❌ 
                            </button>
                        @endif

                        <input type="text" class="form-control mb-2" wire:model="rows.{{ $index }}.title" placeholder="PDF Title">

                        <input type="file" class="form-control mb-2" wire:model="rows.{{ $index }}.pdf">

                        <input type="date" class="form-control mb-2" wire:model="rows.{{ $index }}.date">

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
