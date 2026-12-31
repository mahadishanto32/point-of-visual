<form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Site Name <span class="text-danger">*</span></label>
        <div class="col-sm-9"><input class="form-control" name="site_name" value="{{ old('site_name', $setting->site_name) }}" required></div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Tagline</label>
        <div class="col-sm-9"><input class="form-control" name="tagline" value="{{ old('tagline', $setting->tagline) }}"></div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Logo</label>
        <div class="col-sm-9">
            @if ($setting->logo)<img src="{{ Storage::url($setting->logo) }}" alt="Logo" class="img-thumbnail mb-2" width="160">@endif
            <input type="file" class="form-control" name="logo" accept="image/*">
        </div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Favicon</label>
        <div class="col-sm-9">
            @if ($setting->favicon)<img src="{{ Storage::url($setting->favicon) }}" alt="Favicon" class="img-thumbnail mb-2" width="64">@endif
            <input type="file" class="form-control" name="favicon" accept="image/*">
        </div>
    </div>

    <h5 class="mt-4 mb-3">Contact Information</h5>
    @foreach (['phone' => 'Phone', 'email' => 'Email', 'whatsapp' => 'WhatsApp', 'address' => 'Address', 'working_hours' => 'Working Hours'] as $field => $label)
        <div class="form-group row">
            <label class="col-sm-3 col-form-label">{{ $label }}</label>
            <div class="col-sm-9"><input class="form-control" name="{{ $field }}" value="{{ old($field, $setting->{$field}) }}"></div>
        </div>
    @endforeach

    <h5 class="mt-4 mb-3">Footer and SEO</h5>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Copyright Text</label>
        <div class="col-sm-9"><input class="form-control" name="copyright_text" value="{{ old('copyright_text', $setting->copyright_text) }}"></div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Meta Title</label>
        <div class="col-sm-9"><input class="form-control" name="meta_title" value="{{ old('meta_title', $setting->meta_title) }}"></div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">Meta Description</label>
        <div class="col-sm-9"><textarea class="form-control" name="meta_description" rows="3">{{ old('meta_description', $setting->meta_description) }}</textarea></div>
    </div>
    <div class="form-group row">
        <label class="col-sm-3 col-form-label">OG Image</label>
        <div class="col-sm-9">
            @if ($setting->og_image)<img src="{{ Storage::url($setting->og_image) }}" alt="OG image" class="img-thumbnail mb-2" width="160">@endif
            <input type="file" class="form-control" name="og_image" accept="image/*">
        </div>
    </div>

    @include('admin.components.form-actions', ['submit' => 'Save Settings', 'cancelUrl' => route('dashboard')])
</form>
