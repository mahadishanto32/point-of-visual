@php($isEdit = isset($portfolioCategory))
<form method="POST" action="{{ $isEdit ? route('admin.portfolio-categories.update', $portfolioCategory) : route('admin.portfolio-categories.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <x-admin.form.input name="name" label="Name" :value="$portfolioCategory->name ?? ''" :required="true" />
    <x-admin.form.input name="slug" label="Slug" :value="$portfolioCategory->slug ?? ''" help="Leave blank to generate it from the name." />
    <x-admin.form.input name="sort_order" label="Sort Order" type="number" :value="$portfolioCategory->sort_order ?? 0" />
    <x-admin.form.checkbox name="status" label="Status" :checked="$portfolioCategory->status ?? true" />
    @include('admin.components.form-actions', ['submit' => $isEdit ? 'Update Category' : 'Create Category', 'cancelUrl' => route('admin.portfolio-categories.index')])
</form>
