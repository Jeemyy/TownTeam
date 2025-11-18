<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;
use Laravel\Pail\Files;

class AdminController extends Controller
{
    //
    public function index()
    {
        return view('admin.index');
    }

    public function brands()
    {
        $brands = Brand::orderBy('id', 'DESC')->paginate(10);

        return view('admin.brands', compact('brands'));
    }
    public function add_brand()
    {
        return view('admin.brands-add');
    }
    public function store_brand(Request $request)
    {
        $request->validate([
            "name" => 'required',
            'slug' => 'required|unique:brands,slug',
            'image' => 'mimes:png,jpg,jpeg|max:2048'
        ]);


        $newBrand = new Brand();
        $newBrand->name = $request->name;
        $newBrand->slug = Str::slug($request->slug);
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/brands'), $imageName);
            $newBrand->image = $imageName;
        }
        $newBrand->save();

        return redirect()->route('admin.brands')->with('status', 'The new Brand is Successfully Stored!');
    }
    public function edit_brand($id)
    {
        $brand = Brand::findOrFail($id);
        return view('admin.brands-edit', compact('brand'));
    }
    public function update_brand(Request $request)
    {
        $request->validate([
            "name" => 'required',
            'slug' => 'required|unique:brands,slug',
            'image' => 'mimes:png,jpg,jpeg|max:2048'
        ]);
        // dd($request->id);
        $currentBrand = Brand::find($request->id);
        $currentBrand->name = $request->name;
        $currentBrand->slug = Str::slug($request->slug);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($currentBrand->image && File::exists(public_path('uploads/brands/' . $currentBrand->image))) {
                File::delete(public_path('uploads/brands/' . $currentBrand->image));
            }

            // Upload new image
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/brands'), $imageName);
            $currentBrand->image = $imageName;
        }
        $currentBrand->save();
        return redirect()->route('admin.brands')->with('status', 'The Brand is Successfully Updated!');
        // return view('welcome');
    }

    public function delete_brand($id)
    {
        $brand = Brand::where('id', $id)->first();
        $brand->delete();
        return redirect()->back();
    }

    public function category()
    {
        $categories = Category::orderBy('id', 'DESC')->paginate(10);
        return view('admin.category', compact('categories'));
    }

    public function add_category()
    {
        return view('admin.category_add');
    }

    public function store_category(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:categories,slug',
            'image' => 'mimes:png,jpg,jpeg|max:2048',
        ]);

        $category = new Category();
        $category->name = $request->name;
        $category->slug = Str::slug($request->slug);
        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/categories'), $imageName);
            $category->image = $imageName;
        }
        $category->save();
        return redirect()->route('admin.categories')->with('status', "Store New Category Is Successfully");
    }
    public function edit_category($id)
    {
        $category = Category::findOrFail($id);
        return view('admin.category_edit', compact('category'));
    }

    public function update_category(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'slug' => 'required|unique:categories,slug',
            'image' => 'mimes:png,jpg,jpeg|max:2048',
        ]);

        $category = Category::find($request->id);
        $category->name = $request->name;
        $category->slug = Str::slug($request->slug);
        if ($request->hasFile('image')) {
            if (File::exists(public_path('uploads/categories/', $category->image))) {
                File::delete(public_path('uploads/categories/', $category->image));
            }
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/categories'), $imageName);
            $category->image = $imageName;
        }
        $category->save();
        return redirect()->route('admin.categories')->with('status', "Update The Category Is Successfully");
    }
    public function delete_category($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();
        return redirect()->back()->with('status', "Delete Category Is Successfully");
    }

    public function product()
    {
        $products = Product::orderBy('created_at', 'DESC')->paginate(10);
        return view('admin.product', compact('products'));
    }
    public function add_product(){
        $categories = Category::select('id', 'name')->orderBy('id')->get();
        $brands = Brand::select('id', 'name')->orderBy('id')->get();

        return view('admin.product-add', compact('categories', 'brands'));
    }
    public function product_store(Request $request){
        $request->validate([
            "name" => "required",
            "slug" => "required|unique:products,slug",
            "short_description" => "required",
            "description" => "required",
            "regular_price" => "required",
            "sale_price" => "required",
            "SKU" => "required",
            "stock_status" => "required",
            "featured" => "required",
            "quantity" => "required",
            "image" => "required|mimes: png, jpg, jpeg|max: 2048",
            "category_id" => "required",
            "brand_id" => "required",
        ]);
    }
}
