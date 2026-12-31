<form method="POST" action="{{ route('admin.about-sections.update') }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <x-admin.form.input name="title" label="Title" :value="$aboutSection->title" :required="true" />
    <x-admin.form.textarea name="description" label="Description" :value="$aboutSection->description" :rows="3" />
    <x-admin.form.textarea name="content" label="Content" :value="$aboutSection->content" :rows="6" />
    <x-admin.form.image name="image" label="Studio Image" :value="$aboutSection->image" />
    <x-admin.form.input name="location" label="Location" :value="$aboutSection->location" />
    <x-admin.form.textarea name="highlights" label="Highlights" :value="implode("\n", $aboutSection->highlights ?? [])" help="Enter one highlight per line." />
    <x-admin.form.checkbox name="status" label="Status" :checked="$aboutSection->status" />
    @include('admin.components.form-actions', ['submit' => 'Save About Section', 'cancelUrl' => route('dashboard')])
</form>
