<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $query = ContactMessage::latest();

        if ($request->filter === 'unread') {
            $query->unread();
        } elseif ($request->filter === 'read') {
            $query->where('is_read', true);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('subjek', 'like', "%{$search}%");
            });
        }

        $messages = $query->paginate(20)->withQueryString();
        $unreadCount = ContactMessage::unread()->count();

        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    public function show(ContactMessage $message)
    {
        if (!$message->is_read) {
            $message->markAsRead();
        }

        return view('admin.messages.show', compact('message'));
    }

    public function saveNotes(Request $request, ContactMessage $message)
    {
        $request->validate(['admin_notes' => 'nullable|string|max:2000']);
        $message->update(['admin_notes' => $request->admin_notes]);

        return back()->with('success', 'Catatan berhasil disimpan.');
    }

    public function markRead(ContactMessage $message)
    {
        $message->markAsRead();
        return back()->with('success', 'Pesan ditandai sudah dibaca.');
    }

    public function markUnread(ContactMessage $message)
    {
        $message->update(['is_read' => false, 'read_at' => null]);
        return back()->with('success', 'Pesan ditandai belum dibaca.');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.messages.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }

    public function bulkDelete(Request $request)
    {
        $request->validate(['ids' => 'required|array']);
        ContactMessage::whereIn('id', $request->ids)->delete();
        return back()->with('success', count($request->ids) . ' pesan berhasil dihapus.');
    }
}
