@php($isEdit = isset($portfolioProject))
<form method="POST" enctype="multipart/form-data" action="{{ $isEdit ? route('admin.portfolio-projects.update', $portfolioProject) : route('admin.portfolio-projects.store') }}">
    @csrf
    @if ($isEdit) @method('PUT') @endif
    <div class="form-group row"><label class="col-sm-3 col-form-label" for="portfolio_category_id">Category</label><div class="col-sm-9"><select id="portfolio_category_id" name="portfolio_category_id" class="form-control"><option value="">Uncategorized</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) old('portfolio_category_id', $portfolioProject->portfolio_category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>@endforeach</select></div></div>
    <x-admin.form.input name="title" label="Title" :value="$portfolioProject->title ?? ''" :required="true" />
    <x-admin.form.input name="slug" label="Slug" :value="$portfolioProject->slug ?? ''" help="Leave blank to generate it from the title." />
    <x-admin.form.textarea name="description" label="Description" :value="$portfolioProject->description ?? ''" />
    <x-admin.form.input name="project_url" label="Project URL" type="url" :value="$portfolioProject->project_url ?? ''" />
    <x-admin.form.input name="service_name" label="Service Name" :value="$portfolioProject->service_name ?? ''" />
    <x-admin.form.image name="thumbnail" label="Thumbnail" :value="$portfolioProject->thumbnail ?? null" />
    <x-admin.form.image name="gallery" label="Gallery" :value="$portfolioProject->gallery ?? []" :multiple="true" />
    <x-admin.form.input name="sort_order" label="Sort Order" type="number" :value="$portfolioProject->sort_order ?? 0" />
    <div class="form-group row"><label class="col-sm-3 col-form-label" for="featured">Featured</label><div class="col-sm-9"><div class="form-check"><input type="hidden" name="featured" value="0"><input id="featured" type="checkbox" name="featured" value="1" class="form-check-input" @checked(old('featured', $portfolioProject->featured ?? false))><label class="form-check-label" for="featured">Featured project</label></div></div></div>
    <x-admin.form.checkbox name="status" label="Status" :checked="$portfolioProject->status ?? true" />
    @include('admin.components.form-actions', ['submit' => $isEdit ? 'Update Project' : 'Create Project', 'cancelUrl' => route('admin.portfolio-projects.index')])
</form>
