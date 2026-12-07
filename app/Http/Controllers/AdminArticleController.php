<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminArticleController extends Controller
{
    
    public function index()
    {
        $articles = Article::latest()->paginate(10);

        return view('admin.articles.index', compact('articles'));
    }

    
    public function create()
    {
        return view('admin.articles.create');
    }

    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $originalSlug = $validated['slug'];
        $counter = 1;

        while (Article::where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        if ($request->hasFile('image')) {
            $folder = public_path('images/articles');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $imageName = Str::uuid() . '.' . $request->file('image')->extension();

            $request->file('image')->move($folder, $imageName);

            $validated['image'] = $imageName;
        }

        Article::create($validated);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil ditambahkan.');
    }

    
    public function show(string $id)
    {
        $article = Article::findOrFail($id);

        return view('admin.articles.show', compact('article'));
    }

   
    public function edit(string $id)
    {
        $article = Article::findOrFail($id);

        return view('admin.articles.edit', compact('article'));
    }

    
    public function update(Request $request, string $id)
    {
        $article = Article::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'status' => 'required|in:draft,published',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $originalSlug = $validated['slug'];
        $counter = 1;

        while (
            Article::where('slug', $validated['slug'])
                ->where('id', '!=', $article->id)
                ->exists()
        ) {
            $validated['slug'] = $originalSlug . '-' . $counter;
            $counter++;
        }

        if ($request->hasFile('image')) {
            $folder = public_path('images/articles');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $imageName = Str::uuid() . '.' . $request->file('image')->extension();

            $request->file('image')->move($folder, $imageName);

            if ($article->image && file_exists($folder . '/' . basename($article->image))) {
                unlink($folder . '/' . basename($article->image));
            }

            $validated['image'] = $imageName;
        }

        $article->update($validated);

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    
    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);

        $imagePath = public_path('images/articles/' . basename($article->image ?? ''));

        if ($article->image && file_exists($imagePath)) {
            unlink($imagePath);
        }

        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}