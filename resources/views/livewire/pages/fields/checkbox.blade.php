<div class="form-check mb-2">

    @php
        // Build proper binding path
        if(isset($index)){
            $modelPath = "content.{$block['group']}.{$index}.{$field['name']}";
        } else {
            $modelPath = "content.{$block['group']}.{$field['name']}";
        }

        // Get current value safely
        $value = data_get($this, $modelPath);
    @endphp

    <input type="checkbox"
           class="form-check-input"
           wire:model="{{ $modelPath }}"
           value="1">

    <label class="form-check-label">
        {{ $field['label'] ?? ucfirst($field['name']) }}
    </label>

</div>