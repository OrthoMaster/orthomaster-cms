<?php

namespace App\Http\Controllers\Shop\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shop\Category;
use App\Models\Shop\ProductImage;
use App\Services\Shop\ProductImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** Rayons de la boutique (CMS). */
class CategoryController extends Controller
{
    public function __construct(private ProductImageService $images)
    {
    }

    /** GET /admin/shop/categories */
    public function index(Request $request)
    {
        return view('shop.admin.categories.index', [
            'categories' => Category::withCount('products')->ordered()->get(),
            'editing'    => $request->filled('edit') ? Category::findOrFail($request->integer('edit')) : null,
        ]);
    }

    /** POST /admin/shop/categories */
    public function store(Request $request)
    {
        return $this->save($request, new Category());
    }

    /** PUT /admin/shop/categories/{category} */
    public function update(Request $request, Category $category)
    {
        return $this->save($request, $category);
    }

    /** DELETE /admin/shop/categories/{category} */
    public function destroy(Category $category)
    {
        // Produits supprimés compris : ils gardent leur rayon pour l'historique des commandes.
        if ($category->products()->withTrashed()->exists()) {
            return back()->with(['message' => 'Ce rayon contient des produits : déplacez-les ou désactivez le rayon.', 'alert-type' => 'error']);
        }

        ProductImage::deleteFile($category->image);
        $category->delete();

        return redirect()->route('shop.admin.categories.index')->with(['message' => 'Rayon supprimé.', 'alert-type' => 'success']);
    }

    private function save(Request $request, Category $category)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:80',
            'position' => 'nullable|integer|min:0|max:9999',
            'image'    => array_merge(['nullable'], ProductImageService::rules()),
        ], [
            'name.required' => 'Indiquez le nom du rayon.',
            'image.mimes'   => 'Formats acceptés : JPG, PNG ou WebP.',
            'image.max'     => 'L’image doit faire 8 Mo au maximum.',
        ]);

        $category->fill([
            'name'       => trim($data['name']),
            'position'   => $data['position'] ?? ((int) Category::max('position') + 1),
            'active_flg' => $request->boolean('active_flg'),
        ]);

        // L'adresse ne change plus ensuite : un lien déjà partagé reste valable.
        if (!$category->exists) {
            $category->slug = $this->uniqueSlug($category->name);
        }

        if ($request->hasFile('image')) {
            $old = $category->image;
            $category->image = $this->images->store($request->file('image'), 'rayons');
            ProductImage::deleteFile($old);
        }

        $category->save();

        return redirect()->route('shop.admin.categories.index')->with(['message' => 'Rayon enregistré.', 'alert-type' => 'success']);
    }

    private function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'rayon';
        $slug = $base;
        for ($i = 2; Category::where('slug', $slug)->exists(); $i++) {
            $slug = $base . '-' . $i;
        }

        return $slug;
    }
}
