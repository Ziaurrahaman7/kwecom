@if ($errors->any())
    <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
        <p class="font-medium">Please fix the following:</p>
        <ul class="mt-1.5 list-inside list-disc space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ isset($category) ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    @csrf
    @if(isset($category)) @method('PUT') @endif

    <div class="space-y-6 lg:col-span-2">
        <div class="rounded-2xl border border-zinc-200 bg-white p-6">
            <label class="label-field">Category Name</label>
            <input type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required placeholder="e.g. Women" class="input-field" />

            <label class="label-field mt-5">Description</label>
            <textarea name="description" rows="4" placeholder="Short description shown on the storefront" class="input-field">{{ old('description', $category->description ?? '') }}</textarea>
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-2xl border border-zinc-200 bg-white p-6">
            <label class="label-field">Category Image</label>
            @if(isset($category) && $category->image)
                <img src="{{ $category->image_url }}" alt="" class="mb-3 h-32 w-full rounded-xl object-cover" />
            @endif
            <input type="file" name="image" accept="image/*" class="block w-full text-sm text-zinc-600 file:mr-3 file:rounded-lg file:border-0 file:bg-zinc-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-zinc-700 hover:file:bg-zinc-200" />
            <p class="mt-2 text-xs text-zinc-400">Leave empty to keep the current image.</p>

            <label class="mt-5 flex items-center gap-2.5 text-sm text-zinc-600">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }} class="h-4 w-4 rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900" />
                Active on storefront
            </label>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.categories.index') }}" class="btn btn-outline flex-1 !py-2.5 text-sm">Cancel</a>
            <button type="submit" class="btn btn-primary flex-1 !py-2.5 text-sm">{{ isset($category) ? 'Save Changes' : 'Create Category' }}</button>
        </div>
    </div>
</form>
