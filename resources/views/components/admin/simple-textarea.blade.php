<style>
        .description label {
            display: block;
            font-size: 12px;
            color: var(--color-text-secondary);
            margin-bottom: 5px;
        }

        .description textarea {
            width: 100%;
            padding: 8px 10px;
            border: 0.5px solid var(--color-border-secondary);
            border-radius: var(--border-radius-md);
            font-size: 14px;
            font-family: var(--font-sans);
            background: var(--color-background-primary);
            color: var(--color-text-primary);
            resize: vertical;
        }

        .description textarea:focus {
            outline: none;
            border-color: #86b7fe;
        }
</style>

@props(['name', 'label', 'oldvalue' => '', 'placeholder' => ''])
<div class="form-group description">
  <label for="{{ $name }}">{{ $label }}</label>
  <textarea name="{{ $name }}" id="{{ $name }}" cols="30" rows="10" placeholder="{{ $placeholder }}">{{ $oldvalue ? $oldvalue : (old($name) ? old($name) : '') }}</textarea>
</div>