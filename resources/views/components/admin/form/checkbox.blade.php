@props(['name', 'label', 'checked' => false])
<div class="form-group row">
    <label class="col-sm-3 col-form-label" for="{{ $name }}">{{ $label }}</label>
    <div class="col-sm-9">
        <div class="form-check">
            <input type="hidden" name="{{ $name }}" value="0">
            <input id="{{ $name }}" type="checkbox" name="{{ $name }}" value="1" class="form-check-input" @checked(old($name, $checked))>
            <label class="form-check-label" for="{{ $name }}">Active</label>
        </div>
    </div>
</div>
