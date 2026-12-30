<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Http\Requests\TicketTypeRequest;
use App\Models\Event;
use App\Models\TicketType;

class TicketTypeController extends Controller
{
    public function create(Event $event)
    {
        $this->authorize('update', $event);

        return view('organizer.ticket-types.create', compact('event'));
    }

    public function store(TicketTypeRequest $request, Event $event)
    {
        $this->authorize('update', $event);

        $event->ticketTypes()->create($request->validated() + ['sold' => 0, 'reserved' => 0]);

        return redirect()->route('organizer.events.index')
            ->with('success', 'Đã thêm loại vé.');
    }

    public function edit(Event $event, TicketType $ticketType)
    {
        $this->authorize('update', $event);
        $this->ensureBelongsTo($event, $ticketType);

        return view('organizer.ticket-types.edit', compact('event', 'ticketType'));
    }

    public function update(TicketTypeRequest $request, Event $event, TicketType $ticketType)
    {
        $this->authorize('update', $event);
        $this->ensureBelongsTo($event, $ticketType);

        $data = $request->validated();

        // Không cho giảm số lượng xuống dưới số vé đã bán và đang giữ (NFR-09)
        if ($data['quantity'] < $ticketType->sold + $ticketType->reserved) {
            return back()->withInput()->with(
                'error',
                'Số lượng không được nhỏ hơn số vé đã bán và đang giữ ('
                    .($ticketType->sold + $ticketType->reserved).').'
            );
        }

        $ticketType->update($data);

        return redirect()->route('organizer.events.index')
            ->with('success', 'Đã cập nhật loại vé.');
    }

    public function destroy(Event $event, TicketType $ticketType)
    {
        $this->authorize('update', $event);
        $this->ensureBelongsTo($event, $ticketType);

        if ($ticketType->sold > 0 || $ticketType->reserved > 0) {
            return back()->with('error', 'Không thể xóa loại vé đã có vé bán hoặc đang giữ.');
        }

        $ticketType->delete();

        return redirect()->route('organizer.events.index')
            ->with('success', 'Đã xóa loại vé.');
    }

    private function ensureBelongsTo(Event $event, TicketType $ticketType): void
    {
        abort_if($ticketType->event_id !== $event->id, 404);
    }
}