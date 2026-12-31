@props(['name', 'label', 'type' => 'text', 'value' => '', 'required' => false, 'help' => null])
<div class="form-group row">
    <label class="col-sm-3 col-form-label" for="{{ $name }}">{{ $label }} @if ($required)<span class="text-danger">*</span>@endif</label>
    <div class="col-sm-9">
        <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}" class="form-control @error($name) is-invalid @enderror" @required($required)>
        @error($name)<div class="invalid-feedback">{{ $message }}</div>@enderror
        @if ($help)<small class="form-text text-muted">{{ $help }}</small>@endif
    </div>
</div>
