<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\PageRequest;
use App\Models\Page;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PageController extends Controller
{
    public function index(): View
    {
        return view('backend.pages.index', [
            'pages' => Page::latest()->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('backend.pages.create');
    }

    public function store(PageRequest $request): RedirectResponse
    {
        Page::create($request->validated());

        return redirect()->route('backend.pages.index')->with('success', 'Page created successfully.');
    }

    public function edit(Page $page): View
    {
        return view('backend.pages.edit', compact('page'));
    }

    public function update(PageRequest $request, Page $page): RedirectResponse
    {
        $page->update($request->validated());

        return redirect()->route('backend.pages.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page): RedirectResponse
    {
        $page->delete();

        return redirect()->route('backend.pages.index')->with('success', 'Page deleted successfully.');
    }
}
