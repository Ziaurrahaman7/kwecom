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

<form action="{{ isset($product) ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    @csrf
    @if(isset($product)) @method('PUT') @endif

    <div class="space-y-6 lg:col-span-2">
        {{-- Basic info --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-6">
            <h2 class="text-sm font-semibold text-zinc-900">Basic Information</h2>
            <div class="mt-4 space-y-4">
                <div>
                    <label class="label-field">Product Name</label>
                    <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required class="input-field" />
                </div>
                <div>
                    <label class="label-field">Description</label>
                    <textarea name="description" rows="4" class="input-field">{{ old('description', $product->description ?? '') }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="label-field">Category</label>
                        <select name="category_id" required class="input-field">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $product->category_id ?? '') == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="label-field">Badge</label>
                        <select name="badge" class="input-field">
                            <option value="" {{ old('badge', $product->badge ?? '') === '' ? 'selected' : '' }}>None</option>
                            <option value="New" {{ old('badge', $product->badge ?? '') === 'New' ? 'selected' : '' }}>New</option>
                            <option value="Sale" {{ old('badge', $product->badge ?? '') === 'Sale' ? 'selected' : '' }}>Sale</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pricing & inventory --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-6">
            <h2 class="text-sm font-semibold text-zinc-900">Pricing &amp; Inventory</h2>
            <div class="mt-4 grid grid-cols-2 gap-4">
                <div>
                    <label class="label-field">Price (৳)</label>
                    <input type="number" name="price" min="0" value="{{ old('price', $product->price ?? '') }}" required class="input-field" />
                </div>
                <div>
                    <label class="label-field">Compare-at Price (৳)</label>
                    <input type="number" name="old_price" min="0" value="{{ old('old_price', $product->old_price ?? '') }}" class="input-field" />
                </div>
                <div>
                    <label class="label-field">SKU</label>
                    <input type="text" name="sku" value="{{ old('sku', $product->sku ?? '') }}" required class="input-field" />
                </div>
                <div>
                    <label class="label-field">Stock Quantity</label>
                    <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? '') }}" required class="input-field" />
                </div>
            </div>
        </div>

        {{-- Variants --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-6">
            <h2 class="text-sm font-semibold text-zinc-900">Variants</h2>
            <div class="mt-4 space-y-4">
                <div>
                    <label class="label-field">Colors (comma separated)</label>
                    <input type="text" name="colors" value="{{ old('colors', isset($product) ? implode(', ', $product->colors ?? []) : '') }}" placeholder="Black, Navy, Camel" class="input-field" />
                </div>
                <div>
                    <label class="label-field">Sizes (comma separated)</label>
                    <input type="text" name="sizes" value="{{ old('sizes', isset($product) ? implode(', ', $product->sizes ?? []) : '') }}" placeholder="S, M, L, XL" class="input-field" />
                </div>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        {{-- Images --}}
        <div class="rounded-2xl border border-zinc-200 bg-white p-6">
            <h2 class="text-sm font-semibold text-zinc-900">Images</h2>

            <div class="mt-4">
                <label class="label-field">Main Image</label>
                @if(isset($product) && $product->image)
                    <img src="{{ $product->image_url }}" alt="" class="mb-2 h-40 w-full rounded-xl object-cover" />
                @endif
                <input type="file" name="image" accept="image/*" class="block w-full text-sm text-zinc-600 file:mr-3 file:rounded-lg file:border-0 file:bg-zinc-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-zinc-700 hover:file:bg-zinc-200" />
            </div>

            <div class="mt-4">
                <label class="label-field">Hover Image (optional)</label>
                @if(isset($product) && $product->image_hover)
                    <img src="{{ $product->image_hover_url }}" alt="" class="mb-2 h-40 w-full rounded-xl object-cover" />
                @endif
                <input type="file" name="image_hover" accept="image/*" class="block w-full text-sm text-zinc-600 file:mr-3 file:rounded-lg file:border-0 file:bg-zinc-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-zinc-700 hover:file:bg-zinc-200" />
            </div>

            <div class="mt-4">
                <label class="label-field">Gallery Images (optional, replaces existing)</label>
                @if(isset($product) && count($product->gallery_urls))
                    <div class="mb-2 grid grid-cols-4 gap-2">
                        @foreach($product->gallery_urls as $img)
                            <img src="{{ $img }}" alt="" class="aspect-square rounded-lg object-cover" />
                        @endforeach
                    </div>
                @endif
                <input type="file" name="gallery[]" accept="image/*" multiple class="block w-full text-sm text-zinc-600 file:mr-3 file:rounded-lg file:border-0 file:bg-zinc-100 file:px-3 file:py-2 file:text-xs file:font-medium file:text-zinc-700 hover:file:bg-zinc-200" />
            </div>

            <p class="mt-3 text-xs text-zinc-400">Leave any image field empty to keep the current image.</p>

            <label class="mt-5 flex items-center gap-2.5 text-sm text-zinc-600">
                <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} class="h-4 w-4 rounded border-zinc-300 text-zinc-900 focus:ring-zinc-900" />
                Active on storefront
            </label>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.products.index') }}" class="btn btn-outline flex-1 !py-2.5 text-sm">Cancel</a>
            <button type="submit" class="btn btn-primary flex-1 !py-2.5 text-sm">{{ isset($product) ? 'Save Changes' : 'Create Product' }}</button>
        </div>
    </div>
</form>
