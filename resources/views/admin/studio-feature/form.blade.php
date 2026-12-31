@php($isEdit = isset($studioFeature))
<form method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('admin.studio-features.update', $studioFeature) : route('admin.studio-features.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <x-admin.form.input name="title" label="Title" :value="$studioFeature->title ?? ''" :required="true" />
    <x-admin.form.textarea name="description" label="Description" :value="$studioFeature->description ?? ''" :rows="3" />
    <x-admin.form.input name="icon" label="Icon" :value="$studioFeature->icon ?? ''" help="Font Awesome or Themify icon class." />
    <x-admin.form.textarea name="points" label="Points" :value="implode("\n", $studioFeature->points ?? [])" help="Enter one point per line." />
    <x-admin.form.image name="image" label="Image" :value="$studioFeature->image ?? null" />
    <x-admin.form.input name="sort_order" label="Sort Order" type="number" :value="$studioFeature->sort_order ?? 0" />
    <x-admin.form.checkbox name="status" label="Status" :checked="$studioFeature->status ?? true" />
    @include('admin.components.form-actions', ['submit' => $isEdit ? 'Update Feature' : 'Create Feature', 'cancelUrl' => route('admin.studio-features.index')])
</form>
