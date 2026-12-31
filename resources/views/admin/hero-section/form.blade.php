<form method="POST" action="{{ route('admin.hero-sections.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <x-admin.form.input name="title" label="Title" :value="$heroSection->title" :required="true" />
    <x-admin.form.textarea name="subtitle" label="Subtitle" :value="$heroSection->subtitle" :rows="2" />
    <x-admin.form.textarea name="description" label="Description" :value="$heroSection->description" />
    <x-admin.form.input name="primary_button_text" label="Primary Button Text" :value="$heroSection->primary_button_text" />
    <x-admin.form.input name="primary_button_url" label="Primary Button URL" :value="$heroSection->primary_button_url" />
    <x-admin.form.input name="secondary_button_text" label="Secondary Button Text" :value="$heroSection->secondary_button_text" />
    <x-admin.form.input name="secondary_button_url" label="Secondary Button URL" :value="$heroSection->secondary_button_url" />
    <x-admin.form.image name="hero_image" label="Hero Image" :value="$heroSection->hero_image" />
    <x-admin.form.checkbox name="status" label="Status" :checked="$heroSection->status" />
    @include('admin.components.form-actions', ['submit' => 'Save Hero Section', 'cancelUrl' => route('dashboard')])
</form>
