@php($isEdit = isset($faq))
<form method="POST" action="{{ $isEdit ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <x-admin.form.input name="question" label="Question" :value="$faq->question ?? ''" :required="true" />
    <x-admin.form.textarea name="answer" label="Answer" :value="$faq->answer ?? ''" :rows="6" :required="true" />
    <x-admin.form.input name="sort_order" label="Sort Order" type="number" :value="$faq->sort_order ?? 0" />
    <x-admin.form.checkbox name="status" label="Status" :checked="$faq->status ?? true" />
    @include('admin.components.form-actions', ['submit' => $isEdit ? 'Update FAQ' : 'Create FAQ', 'cancelUrl' => route('admin.faqs.index')])
</form>
