@php($isEdit = isset($testimonial))
<form method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <x-admin.form.input name="name" label="Client Name" :value="$testimonial->name ?? ''" :required="true" />
    <x-admin.form.input name="company" label="Company" :value="$testimonial->company ?? ''" />
    <x-admin.form.image name="photo" label="Client Photo" :value="$testimonial->photo ?? null" />
    <x-admin.form.textarea name="feedback" label="Feedback" :value="$testimonial->feedback ?? ''" :rows="5" :required="true" />
    <div class="form-group row"><label class="col-sm-3 col-form-label" for="rating">Rating <span class="text-danger">*</span></label><div class="col-sm-9"><select id="rating" name="rating" class="form-control">@for ($rating = 5; $rating >= 1; $rating--)<option value="{{ $rating }}" @selected((int) old('rating', $testimonial->rating ?? 5) === $rating)>{{ $rating }} star{{ $rating === 1 ? '' : 's' }}</option>@endfor</select></div></div>
    <x-admin.form.input name="sort_order" label="Sort Order" type="number" :value="$testimonial->sort_order ?? 0" />
    <x-admin.form.checkbox name="status" label="Status" :checked="$testimonial->status ?? true" />
    @include('admin.components.form-actions', ['submit' => $isEdit ? 'Update Testimonial' : 'Create Testimonial', 'cancelUrl' => route('admin.testimonials.index')])
</form>
