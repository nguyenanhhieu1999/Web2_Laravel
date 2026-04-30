<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Database\Eloquent\SoftDeletes;

class CategoriesController extends Controller
{
    public function index(Request $request)
    {
        $query = Category::with('parent')
                ->select('id','name','description','image','parent_id','sort_order','status','slug')
                ->orderBy('created_at','desc');

        // SEARCH
        if($request->filled('name')){
            $query->where(function($q) use ($request){
                $q->where('name','like','%'.$request->name.'%')
                ->orWhere('slug','like','%'.$request->name.'%');
            });
        }

        if ($request->status === '1') { 
            $query->where('status', 1);
        } elseif ($request->status === '0') {
            $query->where('status', 0);
        }

        // SORT
        if($request->filled('sort_by')){
            if($request->sort_by == 'asc'){
                $query->orderBy('name','asc');
            } elseif($request->sort_by == 'desc'){
                $query->orderBy('name','desc');
            }
        }

        $cate = null;
        $categories = Category::all();
        $cates = $query->paginate(5, ['*'], 'page1')->withQueryString();
        $trash = Category::onlyTrashed()->paginate(5, ['*'], 'page2');
        return view('layouts.backend.pages.categories.index', compact('cates','categories','trash'));
    }

    public function create()
    {
        $categories = Category::all();

        return view('layouts.backend.pages.categories.create', compact('categories'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'name' => 'required|min:3|max:255',
            // 'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            'sort_order' => 'nullable|integer|min:0',
            'status' => 'required|in:0,1'
        ],[
            'name.required' => 'Tên danh mục không được để trống',
            'name.min' => 'Tên phải ít nhất 3 ký tự',
            // 'image.image' => 'File phải là hình ảnh',
        ]);
    
        
        $category = new Category();
        $category->name = $request->name;
        $category->slug = Str::slug($request->name);
        $category->parent_id = $request->parent_id ?? 0;
    
        $maxSort = Category::max('sort_order');
        $category->sort_order = $maxSort ? $maxSort + 1 : 1;
        $category->description = $request->description;
        $category->status = $request->status;
    
        // if ($request->hasFile('image')) {
        //     $file = $request->file('image');
    
        //     $filename = Str::slug($request->name) . '-' . time() . '.' . $file->extension();
    
        //     $path = $request->file('image')->store('categorys', 'public');
        // $category->image = basename($path);
        // }
    
        $category->save();
    
        return redirect()->back()->with('success', 'Thêm danh mục thành công');
    }

    public function edit($id)
    {
        $cate = Category::findOrFail($id);
        $categories = Category::all();
        $cates = Category::paginate(5);

        return view('layouts.backend.pages.categories.index',
            compact('cate','categories','cates'));
    }

    public function destroy(string $id)
    {
        $cate = Category::findOrFail($id);
        $cate->delete();

        return redirect()->route('admin.cate.trash');
    }

    public function status($id)
    {
        $category = Category::findOrFail($id);

        $category->status = $category->status == 1 ? 0 : 1;

        $category->save();

        return redirect()->back()->with('success', 'Cập nhật trạng thái thành công');
    }

    public function trash()
    {
        $cates = Category::onlyTrashed()->paginate(5);

        return view('layouts.backend.pages.categories.trash', compact('cates'));
    }

    public function restore($id)
    {
        $cate = Category::onlyTrashed()->findOrFail($id);
        $cate->restore();

        return redirect()->route('admin.cate.trash')
            ->with('success', 'Khôi phục danh mục thành công');
    }

    public function forceDelete($id)
    {
        $cate = Category::onlyTrashed()->findOrFail($id);

        if ($cate->image) {
            Storage::disk('public')->delete('categorys/' . $cate->image);
        }

        $cate->forceDelete();

        return redirect()->route('admin.cate.trash')
            ->with('success', 'Đã xóa vĩnh viễn');
    }

    public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|min:3|max:255',
        // 'image' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        'status' => 'required|in:0,1'
    ]);

    $category = Category::findOrFail($id);

    $category->name = $request->name;
    $category->slug = Str::slug($request->name);
    $category->parent_id = $request->parent_id ?? 0;
    $category->description = $request->description;
    $category->status = $request->status;

    // if ($request->hasFile('image')) {
    //     if ($category->image && Storage::disk('public')->exists('categorys/'.$category->image)) {
    //         Storage::disk('public')->delete('categorys/'.$category->image);
    //     }

    //     $path = $request->file('image')->store('categorys', 'public');
    //     $category->image = basename($path);
    // }

    $category->save();

    return redirect()->route('admin.cate.index')
        ->with('success', 'Cập nhật danh mục thành công');
}
}