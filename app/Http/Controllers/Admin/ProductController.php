<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::with('category')
            ->when($request->query('q'), fn ($q, $search) => $q->where('name', 'like', "%{$search}%")->orWhere('sku', 'like', "%{$search}%"))
            ->when($request->query('category'), fn ($q, $categoryId) => $q->where('category_id', $categoryId))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.products.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['slug'] = $this->uniqueSlug($data['name']);

        if ($request->hasFile('image')) {
            $data['image'] = Storage::disk('public')->put('products', $request->file('image'));
        }

        if ($request->hasFile('image_hover')) {
            $data['image_hover'] = Storage::disk('public')->put('products', $request->file('image_hover'));
        }

        if ($request->hasFile('gallery')) {
            $data['gallery'] = collect($request->file('gallery'))
                ->map(fn ($file) => Storage::disk('public')->put('products', $file))
                ->all();
        }

        Product::create($data);

        return redirect()->route('admin.products.index')->with('success', 'Product created successfully.');
    }

    public function edit(Product $product)
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $data = $this->validated($request, $product->id);

        if ($data['name'] !== $product->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }

        if ($request->hasFile('image')) {
            if ($product->image && ! Str::startsWith($product->image, ['http://', 'https://'])) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = Storage::disk('public')->put('products', $request->file('image'));
        }

        if ($request->hasFile('image_hover')) {
            if ($product->image_hover && ! Str::startsWith($product->image_hover, ['http://', 'https://'])) {
                Storage::disk('public')->delete($product->image_hover);
            }
            $data['image_hover'] = Storage::disk('public')->put('products', $request->file('image_hover'));
        }

        if ($request->hasFile('gallery')) {
            $data['gallery'] = collect($request->file('gallery'))
                ->map(fn ($file) => Storage::disk('public')->put('products', $file))
                ->all();
        }

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        foreach ([$product->image, $product->image_hover, ...($product->gallery ?? [])] as $path) {
            if ($path && ! Str::startsWith($path, ['http://', 'https://'])) {
                Storage::disk('public')->delete($path);
            }
        }

        $product->delete();

        return back()->with('success', 'Product deleted successfully.');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:180',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|integer|min:0',
            'old_price' => 'nullable|integer|min:0',
            'sku' => 'required|string|max:60|unique:products,sku,'.$request->route('product')?->id,
            'stock' => 'required|integer|min:0',
            'badge' => 'nullable|in:New,Sale',
            'colors' => 'nullable|string|max:500',
            'sizes' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
            'image' => 'nullable|image|max:4096',
            'image_hover' => 'nullable|image|max:4096',
            'gallery.*' => 'nullable|image|max:4096',
        ]);

        $validated['is_active'] = $request->boolean('is_active');
        $validated['colors'] = $this->toArray($request->input('colors'));
        $validated['sizes'] = $this->toArray($request->input('sizes'));

        unset($validated['image'], $validated['image_hover'], $validated['gallery']);

        return $validated;
    }

    private function toArray(?string $value): array
    {
        return collect(explode(',', (string) $value))
            ->map(fn ($v) => trim($v))
            ->filter()
            ->values()
            ->all();
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $i = 1;

        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = "{$original}-{$i}";
            $i++;
        }

        return $slug;
    }
}
