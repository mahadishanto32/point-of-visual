@php($isEdit = isset($socialLink))
<form method="POST" action="{{ $isEdit ? route('admin.social-links.update', $socialLink) : route('admin.social-links.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <x-admin.form.input name="platform" label="Platform" :value="$socialLink->platform ?? ''" :required="true" />
    <x-admin.form.input name="icon" label="Icon" :value="$socialLink->icon ?? ''" help="Font Awesome or Themify icon class." />
    <x-admin.form.input name="url" label="URL" type="url" :value="$socialLink->url ?? ''" :required="true" />
    <x-admin.form.input name="sort_order" label="Sort Order" type="number" :value="$socialLink->sort_order ?? 0" />
    <x-admin.form.checkbox name="status" label="Status" :checked="$socialLink->status ?? true" />
    @include('admin.components.form-actions', ['submit' => $isEdit ? 'Update Social Link' : 'Create Social Link', 'cancelUrl' => route('admin.social-links.index')])
</form>
