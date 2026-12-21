<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\BlogRequest;
use App\Models\Blog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        return view('backend.blogs.index', [
            'blogs' => Blog::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('backend.blogs.create');
    }

    /**
     * Store an image uploaded from the blog body editor (CKEditor 5) on the public disk.
     */
    public function uploadEditorImage(Request $request): JsonResponse
    {
        $request->validate([
            'upload' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = $request->file('upload')->store('blogs/content', 'public');

        $normalizedPath = str_replace('\\', '/', $path);

        return response()->json([
            'url' => asset('storage/'.$normalizedPath),
        ]);
    }

    public function store(BlogRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['featured_image'] = $request->hasFile('featured_image')
            ? $request->file('featured_image')->store('blogs', 'public')
            : null;

        Blog::create($data);

        return redirect()->route('backend.blogs.index')->with('success', 'Blog created successfully.');
    }

    public function edit(Blog $blog): View
    {
        return view('backend.blogs.edit', compact('blog'));
    }

    public function update(BlogRequest $request, Blog $blog): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('featured_image')) {
            if ($blog->featured_image) {
                Storage::disk('public')->delete($blog->featured_image);
            }
            $data['featured_image'] = $request->file('featured_image')->store('blogs', 'public');
        } else {
            unset($data['featured_image']);
        }

        $blog->update($data);

        return redirect()->route('backend.blogs.index')->with('success', 'Blog updated successfully.');
    }

    public function destroy(Blog $blog): RedirectResponse
    {
        if ($blog->featured_image) {
            Storage::disk('public')->delete($blog->featured_image);
        }

        $blog->delete();

        return redirect()->route('backend.blogs.index')->with('success', 'Blog deleted successfully.');
    }
}
