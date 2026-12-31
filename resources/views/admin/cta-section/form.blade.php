<form method="POST" action="{{ route('admin.cta-sections.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <x-admin.form.input name="title" label="Heading" :value="$ctaSection->title" :required="true" />
    <x-admin.form.textarea name="description" label="Description" :value="$ctaSection->description" :rows="3" />
    <x-admin.form.input name="primary_button_text" label="Primary Button Text" :value="$ctaSection->primary_button_text" />
    <x-admin.form.input name="primary_button_url" label="Primary Button URL" :value="$ctaSection->primary_button_url" />
    <x-admin.form.input name="secondary_button_text" label="Secondary Button Text" :value="$ctaSection->secondary_button_text" />
    <x-admin.form.input name="secondary_button_url" label="Secondary Button URL" :value="$ctaSection->secondary_button_url" />
    <x-admin.form.image name="background_image" label="Background Image" :value="$ctaSection->background_image" />
    <x-admin.form.checkbox name="status" label="Status" :checked="$ctaSection->status" />
    @include('admin.components.form-actions', ['submit' => 'Save CTA Section', 'cancelUrl' => route('dashboard')])
</form>
