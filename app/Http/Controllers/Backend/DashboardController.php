<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Contact;
use App\Models\Page;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('backend.dashboard.index', [
            'blogCount' => Blog::count(),
            'pageCount' => Page::count(),
            'contactCount' => Contact::count(),
            'pendingContactCount' => Contact::query()->where('status', 'pending')->count(),
            'pendingContacts' => Contact::query()
                ->where('status', 'pending')
                ->latest()
                ->take(8)
                ->get(),
        ]);
    }
}
