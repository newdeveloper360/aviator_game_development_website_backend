<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Http\Requests\Backend\ContactStatusRequest;
use App\Models\Contact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(): View
    {
        return view('backend.contacts.index', [
            'contacts' => Contact::latest()->paginate(15),
        ]);
    }

    public function updateStatus(ContactStatusRequest $request, Contact $contact): RedirectResponse|JsonResponse
    {
        $contact->update($request->validated());

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Contact status updated.',
            ]);
        }

        return back()->with('success', 'Contact status updated.');
    }
}
