<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Support\Facades\Storage;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::where('organizer_id', auth()->id())
            ->with('category')
            ->latest()
            ->paginate(10);

        return view('organizer.events.index', compact('events'));
    }

    public function create()
    {
        $this->authorize('create', Event::class);

        $categories = Category::orderBy('name')->get();

        return view('organizer.events.create', compact('categories'));
    }

    public function store(EventRequest $request)
    {
        $this->authorize('create', Event::class);

        $data = $request->safe()->except('cover_image');
        $data['organizer_id'] = auth()->id();
        $data['status'] = 'draft';

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('events', 'public');
        }

        Event::create($data);

        return redirect()->route('organizer.events.index')
            ->with('success', 'Đã tạo sự kiện. Sự kiện đang ở trạng thái nháp.');
    }

    public function edit(Event $event)
    {
        $this->authorize('update', $event);

        $categories = Category::orderBy('name')->get();

        return view('organizer.events.edit', compact('event', 'categories'));
    }

    public function update(EventRequest $request, Event $event)
    {
        $this->authorize('update', $event);

        $data = $request->safe()->except('cover_image');

        // Sự kiện đã duyệt mà bị sửa thì phải duyệt lại (BR-05)
        $wasPublished = in_array($event->status, ['approved', 'published']);

        if ($wasPublished) {
            $data['status'] = 'pending';
            $data['reject_reason'] = null;
        }

        if ($request->hasFile('cover_image')) {
            if ($event->cover_image) {
                Storage::disk('public')->delete($event->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('events', 'public');
        }

        $event->update($data);

        $message = $wasPublished
            ? 'Đã cập nhật sự kiện. Sự kiện đã được đưa về trạng thái chờ duyệt.'
            : 'Đã cập nhật sự kiện.';

        return redirect()->route('organizer.events.index')
            ->with('success', $message);
    }

    public function destroy(Event $event)
    {
        $this->authorize('delete', $event);

        if ($event->ticketTypes()->where('sold', '>', 0)->exists()) {
            return back()->with('error', 'Không thể xóa sự kiện đã có vé được bán.');
        }

        if ($event->cover_image) {
            Storage::disk('public')->delete($event->cover_image);
        }

        $event->delete();

        return redirect()->route('organizer.events.index')
            ->with('success', 'Đã xóa sự kiện.');
    }

    public function submit(Event $event)
    {
        $this->authorize('update', $event);

        if (! in_array($event->status, ['draft', 'rejected'])) {
            return back()->with('error', 'Chỉ có thể gửi duyệt khi sự kiện đang nháp hoặc bị từ chối.');
        }

        $event->update([
            'status' => 'pending',
            'reject_reason' => null,
        ]);

        return back()->with('success', 'Đã gửi sự kiện để Admin duyệt.');
    }
}