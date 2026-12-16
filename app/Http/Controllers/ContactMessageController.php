<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ContactMessageController extends Controller
{
    /**
     * Admin inbox.
     */
    public function index(): View
    {
        $messages = ContactMessage::latest()->paginate(10);
        $unreadCount = ContactMessage::where('is_read', false)->count();

        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    /**
     * Show a single contact message.
     */
    public function show(ContactMessage $message): View
    {
        return view('admin.messages.show', compact('message'));
    }

    /**
     * Mark the given message as read.
     */
    public function markRead(ContactMessage $message): RedirectResponse
    {
        $message->update(['is_read' => true]);

        return back()->with('success', 'Message marked as read.');
    }

    /**
     * Delete the given message.
     */
    public function destroy(ContactMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('messages.index')->with('success', 'Message deleted successfully!');
    }
}
