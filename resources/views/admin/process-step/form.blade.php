@php($isEdit = isset($processStep))
<form method="POST" action="{{ $isEdit ? route('admin.process-steps.update', $processStep) : route('admin.process-steps.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <x-admin.form.input name="step_number" label="Step Number" :value="$processStep->step_number ?? ''" help="For example: 01 or Brief." />
    <x-admin.form.input name="title" label="Title" :value="$processStep->title ?? ''" :required="true" />
    <x-admin.form.textarea name="description" label="Description" :value="$processStep->description ?? ''" />
    <x-admin.form.input name="sort_order" label="Sort Order" type="number" :value="$processStep->sort_order ?? 0" />
    <x-admin.form.checkbox name="status" label="Status" :checked="$processStep->status ?? true" />
    @include('admin.components.form-actions', ['submit' => $isEdit ? 'Update Step' : 'Create Step', 'cancelUrl' => route('admin.process-steps.index')])
</form>
