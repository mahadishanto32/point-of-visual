@php
    $isEdit = isset($service);
    $action = $isEdit ? route('admin.services.update', $service) : route('admin.services.store');
    $method = $isEdit ? 'PUT' : 'POST';
    $features = old('features', $isEdit ? ($service->features ?? []) : []);
@endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @method($method)

    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Title <span class="text-danger">*</span></label>
        <div class="col-sm-9">
            <input type="text" name="title"
                   class="form-control @error('title') is-invalid @enderror"
                   value="{{ old('title', $service->title ?? '') }}"
                   placeholder="e.g. Web Development">
            @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Slug</label>
        <div class="col-sm-9">
            <input type="text" name="slug"
                   class="form-control @error('slug') is-invalid @enderror"
                   value="{{ old('slug', $service->slug ?? '') }}"
                   placeholder="Leave blank to auto-generate from title">
            @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Icon</label>
        <div class="col-sm-9">
            <input type="text" name="icon"
                   class="form-control @error('icon') is-invalid @enderror"
                   value="{{ old('icon', $service->icon ?? '') }}"
                   placeholder="e.g. fa fa-cogs or ti-settings">
            @error('icon')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <small class="form-text text-muted">Font Awesome / Themify class name.</small>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Short Description</label>
        <div class="col-sm-9">
            <textarea name="short_description" rows="2"
                      class="form-control @error('short_description') is-invalid @enderror"
                      placeholder="Brief one-line summary">{{ old('short_description', $service->short_description ?? '') }}</textarea>
            @error('short_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Description</label>
        <div class="col-sm-9">
            <textarea name="description" rows="5"
                      class="form-control @error('description') is-invalid @enderror"
                      placeholder="Full description">{{ old('description', $service->description ?? '') }}</textarea>
            @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Features</label>
        <div class="col-sm-9">
            <textarea name="features" rows="5"
                      class="form-control @error('features') is-invalid @enderror"
                      placeholder="One feature per line">{{ implode("\n", old('features', $features)) }}</textarea>
            @error('features')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <small class="form-text text-muted">Enter one feature per line.</small>
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Sort Order</label>
        <div class="col-sm-9">
            <input type="number" name="sort_order" min="0"
                   class="form-control @error('sort_order') is-invalid @enderror"
                   value="{{ old('sort_order', $service->sort_order ?? 0) }}">
            @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>

    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Status</label>
        <div class="col-sm-9">
            <div class="form-check">
                <input type="checkbox" name="status" value="1" id="status"
                       class="form-check-input"
                       {{ old('status', $service->status ?? false) ? 'checked' : '' }}>
                <label class="form-check-label" for="status">Active</label>
            </div>
        </div>
    </div>

    <div class="form-group row">
        <div class="col-sm-9 offset-sm-3">
            <button type="submit" class="btn btn-primary">
                {{ $isEdit ? 'Update Service' : 'Create Service' }}
            </button>
            <a href="{{ route('admin.services.index') }}" class="btn btn-light">Cancel</a>
        </div>
    </div>
</form>