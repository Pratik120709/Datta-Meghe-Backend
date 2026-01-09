<div>
    <div class="card">
        <div class="card-body">

            <h4>
                {{ $pageName }}
                <small class="text-muted"> / {{ $sectionName }} / {{ $cardTitle }}</small>
            </h4>

            <hr>

            {{-- <div class="mb-3">
                <label>Description</label>
                <textarea class="form-control" wire:model="content.description" rows="5"></textarea>
            </div>

            <div class="mb-3">
                <label>Image</label>
                <input type="text" class="form-control" wire:model="content.image">
            </div>

            <button wire:click="save" class="btn btn-success">
                Save Sub Page
            </button>

            @if (session()->has('success'))
                <div class="alert alert-success mt-3">
                    {{ session('success') }}
                </div>
            @endif --}}
        </div>
    </div>

</div>
