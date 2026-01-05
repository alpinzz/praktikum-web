<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{

    use AuthorizesRequests;
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        $query = News::with(['category', 'user', 'division'])->latest();

        if ($user->isAuthor()) {
            $query->where('division_id', $user->division_id);
        }

        $news = $query->paginate(10);

        return view('admin.news.index', compact('news'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();

        return view('admin.news.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'required|image|max:2048',
            'content' => 'required'
        ]);

        $data = $request->all();
        $data['user_id'] = $user->id;
        $data['division_id'] = $user->division_id;
        // $data['slug'] = Str::slug($request->title) . '-' . Str::random(4);

        $slug = Str::slug($request->title);
        $count = News::where('slug', 'LIKE', "{$slug}")->count();
        $data['slug'] = $count ? "{$slug}-{$count}" : $slug;

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('news', 'public');
            $data['image'] = '/storage/' . $path;        
        }

        News::create($data);

        return redirect()->route('news.index')->with('success', 'News published successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(News $news)
    {
        if (auth()->user()->isAuthor() && auth()->user()->division_id !== $news->division_id) {
            abort(403);
        }

        $categories = Category::all();
        return view('admin.news.edit', compact('news', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, News $news)
    {
        if (auth()->user()->isAuthor() && auth()->user()->division_id !== $news->division_id) {
            abort(403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
            'content' => 'required'
        ]);

        $data = $request->except(['image', 'slug']);

        if ($news->title !== $request->title) {
            $data['slug'] = Str::slug($request->title) . '-' . Str::random(4);
        }

        if ($request->hasFile('image')) {
            $oldPath = Str_replace('/storage/', '', $news->image);

            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image')->store('news', 'public');
            $data['image'] = '/storage/' . $path;

            $news->update($data);

            return redirect()->route('news.index')->with('success', 'News updated.');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(News $news)
    {
        if (auth()->user()->isAuthor() && auth()->user()->division_id !== $news->division_id) {
            abort(403);
        }

        $oldPath = Str_replace('/storage/', '', $news->image);

            if (Storage::disk('public')->exists($oldPath)) {
                Storage::disk('public')->delete($oldPath);
            }

        $news->delete();

        return redirect()->route('news.index')->with('success', 'News deleted.');
    }
}
