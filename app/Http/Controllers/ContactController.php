<?php

namespace App\Http\Controllers;

use App\Models\Contact;
use App\Models\User;
use App\Notifications\NewMessageNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;

class ContactController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[\p{Nd}\s()+.-]{6,}$/u'],
            'message' => 'required|string|max:5000',
        ]);

        $contact = Contact::create($data);

        // After the response, so a slow or broken Pusher never affects the visitor.
        defer(fn () => rescue(fn () => Notification::send(
            User::whereHas('roles', fn ($q) => $q->whereIn('name', ['admin', 'sup_admin']))->get(),
            new NewMessageNotification($contact)
        )));

        return back()->with('status', __('Message sent. Thank you for writing.'));
    }
}
