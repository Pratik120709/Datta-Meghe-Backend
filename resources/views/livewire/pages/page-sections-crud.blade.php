<div>
    <div class="card mb-3">
        <div class="card-body">
            <h4>
                Manage Sections for:
                <span class="text-primary">{{ $page_name }}</span>
            </h4>
        </div>
    </div>

    <div class="mb-3">
    <label>Select Section</label>

    <select wire:model="section_key"
            wire:change="loadSection"
            class="form-control">

        <option value="">-- Select Section --</option>

        @foreach ($this->sections as $section)
            <option value="{{ $section->section_key }}">
                {{ $section->section_name }}
            </option>
        @endforeach

    </select>
</div>

    {{-- @if(!empty($schema))
    <pre>{{ print_r($schema, true) }}</pre>
@endif --}}


    @if ($schema)
        @foreach ($schema as $block)
            <h5 class="mt-3">{{ ucfirst($block['group']) }}</h5>

            @foreach ($block['fields'] as $field)
                @if ($field['type'] === 'text')
                    <input type="text" class="form-control mb-2"
                        wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
                        placeholder="{{ $field['label'] }}">
                @endif

                @if ($field['type'] === 'textarea')
                    <textarea class="form-control mb-2" wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}"
                        placeholder="{{ $field['label'] }}"></textarea>
                @endif

                @if ($field['type'] === 'image')
                    <input type="file" class="form-control mb-2"
                        wire:model="content.{{ $block['group'] }}.{{ $field['name'] }}">
                @endif
            @endforeach
        @endforeach
    @endif
    @if ($section_key)
        <button wire:click="saveSection" class="btn btn-success mt-3">
            Save Section
        </button>
    @endif




</div>
