<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index(Request $request)
    {
        $query = Contact::query();

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('message', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if ($request->input('status') === 'unread') {
                $query->where('is_read', 0);
            } elseif ($request->input('status') === 'read') {
                $query->where('is_read', 1);
            }
        }

        $contacts = $query->orderBy('created_at', 'desc')->paginate(15)->withQueryString();

        return view('admin.contacts.index', compact('contacts'));
    }

    public function show(Contact $contact)
    {
        // Mark as read automatically when viewed
        if (!$contact->is_read) {
            $contact->is_read = 1;
            $contact->save();
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'contact' => $contact,
                'created_formatted' => $contact->created_at ? $contact->created_at->format('M d, Y h:i A') : 'N/A'
            ]);
        }

        return view('admin.contacts.show', compact('contact'));
    }

    public function toggleRead(Contact $contact)
    {
        $contact->is_read = !$contact->is_read;
        $contact->save();

        return back()->with('success', 'Contact status updated.');
    }

    public function destroy(Contact $contact)
    {
        $contact->delete();
        return redirect()->route('admin.contacts.index')->with('success', 'Contact entry deleted successfully!');
    }
}
