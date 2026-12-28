<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Laravolt\Avatar\Facade as Avatar;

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
            'notifications' => $user->notifications()->latest()->get()
        ]);
    }

    // contact message destroy 
    public function destroyContact(Contact $contact)
    {
        $contact->delete();

        return back()->with('status', 'Contact deleted successfully');
    }
}
