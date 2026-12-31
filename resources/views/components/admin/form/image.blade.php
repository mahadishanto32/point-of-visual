@props(['name', 'label', 'value' => null, 'multiple' => false])
<div class="form-group row">
    <label class="col-sm-3 col-form-label" for="{{ $name }}">{{ $label }}</label>
    <div class="col-sm-9">
        @if ($value)
            @foreach ((array) $value as $image)
                <img src="{{ Storage::url($image) }}" alt="{{ $label }}" class="img-thumbnail mr-2 mb-2" width="120">
            @endforeach
        @endif
        <input id="{{ $name }}" type="file" name="{{ $name }}{{ $multiple ? '[]' : '' }}" class="form-control @error($name) is-invalid @enderror" accept="image/*" @multiple($multiple)>
        @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
        @error($name.'.*')<div class="text-danger small">{{ $message }}</div>@enderror
    </div>
</div>
