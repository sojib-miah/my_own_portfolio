<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AdminController extends Controller
{
    use AuthorizesRequests;

    public function adminDashboard()
    {
        $this->authorize('dashboard.show');

        $contacts = Contact::latest()->paginate(20);

        return Inertia::render('Admin/Index', ['contacts' => $contacts]);
    }

    // push notification
    public function notifications()
    {
        $user = auth()->user();
        $user->unreadNotifications->markAsRead();

        return inertia('Admin/Notifications/NotificationsPage', [
            'notifications' => $user->notifications()->latest()->get(),
        ]);
    }

    // contact message read or unread
    public function readContact(Request $request, Contact $contact)
    {
        $this->authorize('dashboard.show');
        $contact->markRead($request->boolean('read'));

        return back();
    }

    // contact message destroy
    public function destroyContact(Contact $contact)
    {
        $contact->markRead(); // so the bell does not keep counting it
        $contact->delete();

        return back()->with('status', __('Contact deleted successfully'));
    }
}
