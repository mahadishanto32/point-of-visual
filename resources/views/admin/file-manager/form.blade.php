@php($isEdit = isset($fileManager))
<form method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('admin.file-managers.update', $fileManager) : route('admin.file-managers.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif
    @if (! $isEdit)<div class="form-group row"><label class="col-sm-3 col-form-label" for="file">File <span class="text-danger">*</span></label><div class="col-sm-9"><input id="file" type="file" name="file" class="form-control" required><small class="form-text text-muted">Maximum file size: 20 MB.</small></div></div>@endif
    <x-admin.form.input name="name" label="Display Name" :value="$fileManager->name ?? ''" />
    <x-admin.form.input name="alt_text" label="Alt Text" :value="$fileManager->alt_text ?? ''" />
    @include('admin.components.form-actions', ['submit' => $isEdit ? 'Update File' : 'Upload File', 'cancelUrl' => route('admin.file-managers.index')])
</form>
