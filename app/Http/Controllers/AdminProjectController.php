<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;

class AdminProjectController extends Controller
{
    public function index()
    {
        $projects = Project::where('kategori', 'pokemon')
            ->latest()
            ->get();

        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('admin.projects.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $folder = public_path('images');

        if (!is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $imageName = Str::uuid() . '.' .
            $request->file('image')->extension();

        $request->file('image')->move($folder, $imageName);

        $validated['image'] = $imageName;
        $validated['kategori'] = 'pokemon';

        Project::create($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Project $project)
    {
        abort_unless($project->kategori === 'pokemon', 404);

        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        abort_unless($project->kategori === 'pokemon', 404);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'teknologi' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'status' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $folder = public_path('images');

            if (!is_dir($folder)) {
                mkdir($folder, 0755, true);
            }

            $imageName = Str::uuid() . '.' .
                $request->file('image')->extension();

            $request->file('image')->move($folder, $imageName);

            if ($project->image && is_file($folder . '/' . $project->image)) {
                unlink($folder . '/' . $project->image);
            }

            $validated['image'] = $imageName;
        }

        $project->update($validated);

        return redirect()->route('admin.projects.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        abort_unless($project->kategori === 'pokemon', 404);

        $imagePath = public_path('images/' . $project->image);

        if ($project->image && is_file($imagePath)) {
            unlink($imagePath);
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'Produk berhasil dihapus.');
    }

    public function exportPdf()
    {
        $projects = Project::where('kategori', 'pokemon')
            ->latest()
            ->get();

        $pdf = Pdf::loadView('admin.projects.pdf', compact('projects'));

        $pdf->setPaper('a4', 'landscape');

        return $pdf->download('laporan-produk-pokemon-store.pdf');
    }
}