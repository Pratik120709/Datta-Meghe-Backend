<div class="mb-4">

    <h5 class="fw-bold mb-3">
        {{ $block['label'] ?? ucwords(str_replace('_',' ', $block['group'])) }}
    </h5>

    @foreach ($block['fields'] as $field)

        @include('livewire.pages.fields.' . $field['type'], [
            'block' => $block,
            'field' => $field,
            'content' => $content
        ])

    @endforeach

</div>