<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class EventApprovalController extends Controller
{
    public function index()
    {
        $events = Event::where('status', 'pending')
            ->with(['category', 'organizer'])
            ->latest()
            ->paginate(10);

        return view('admin.events.index', compact('events'));
    }

    public function approve(Event $event)
    {
        if ($event->status !== 'pending') {
            return back()->with('error', 'Sự kiện không ở trạng thái chờ duyệt.');
        }

        $event->update([
            'status' => 'published',
            'reject_reason' => null,
        ]);

        return back()->with('success', 'Đã duyệt và công khai sự kiện.');
    }

    public function reject(Request $request, Event $event)
    {
        $request->validate([
            'reject_reason' => ['required', 'string', 'max:500'],
        ]);

        if ($event->status !== 'pending') {
            return back()->with('error', 'Sự kiện không ở trạng thái chờ duyệt.');
        }

        $event->update([
            'status' => 'rejected',
            'reject_reason' => $request->reject_reason,
        ]);

        return back()->with('success', 'Đã từ chối sự kiện.');
    }
}