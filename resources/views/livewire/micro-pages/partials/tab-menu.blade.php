{{-- TAB MENU FORM --}}

@foreach ($content['tabs'] ?? [] as $index => $tab)

    <div class="border rounded p-3 mb-3 bg-light">

        {{-- TAB TITLE --}}
        <input type="text" class="form-control mb-2"
            placeholder="Tab Title"
            wire:model="content.tabs.{{ $index }}.title">

        {{-- TAB TYPE --}}
        <select class="form-control mb-2"
            wire:model="content.tabs.{{ $index }}.type">
            <option value="">-- Select Tab Type --</option>
            <option value="page">Page</option>
            <option value="dropdown">Dropdown</option>
            <option value="pdf">PDF</option>
        </select>

        {{-- PAGE --}}
        @if (($tab['type'] ?? '') === 'page')
            <select class="form-control mb-2"
                wire:model="content.tabs.{{ $index }}.page_id">
                <option value="">-- Select Page --</option>
                @foreach ($pages as $page)
                    <option value="{{ $page->id }}">{{ $page->page_title }}</option>
                @endforeach
            </select>
        @endif

        {{-- PDF --}}
        @if (($tab['type'] ?? '') === 'pdf')
            <input type="file" class="form-control mb-2"
                wire:model="content.tabs.{{ $index }}.pdf">
        @endif

        {{-- DROPDOWN --}}
        @if (($tab['type'] ?? '') === 'dropdown')

            <div class="border p-2 mb-2 bg-white">
                <strong>Dropdown Items</strong>

                @foreach ($tab['items'] ?? [] as $i => $item)

                    <input type="text" class="form-control mb-1"
                        placeholder="Item Title"
                        wire:model="content.tabs.{{ $index }}.items.{{ $i }}.title">

                    <select class="form-control mb-2"
                        wire:model="content.tabs.{{ $index }}.items.{{ $i }}.page_id">
                        <option value="">-- Select Page --</option>
                        @foreach ($pages as $page)
                            <option value="{{ $page->id }}">{{ $page->page_title }}</option>
                        @endforeach
                    </select>

                @endforeach

                <button type="button" class="btn btn-sm btn-outline-primary"
                    wire:click="addDropdownItem({{ $index }})">
                    + Add Dropdown Item
                </button>
            </div>

        @endif

        {{-- REMOVE TAB --}}
        <button type="button" class="btn btn-sm btn-outline-danger"
            wire:click="removeRepeatableItem('tabs', {{ $index }})">
            Remove Tab
        </button>

    </div>

@endforeach

{{-- ADD TAB --}}
<button type="button" class="btn btn-sm btn-primary"
    wire:click="addTab">
    + Add Tab
</button>
