<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sự kiện chờ duyệt</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white shadow sm:rounded-lg p-6 overflow-x-auto">
                <table class="min-w-full text-sm text-left">
                    <thead class="border-b">
                        <tr>
                            <th class="py-2 pr-4">Tên sự kiện</th>
                            <th class="py-2 pr-4">Ban tổ chức</th>
                            <th class="py-2 pr-4">Danh mục</th>
                            <th class="py-2 pr-4">Bắt đầu</th>
                            <th class="py-2">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($events as $event)
                            <tr class="border-b align-top">
                                <td class="py-2 pr-4">{{ $event->title }}</td>
                                <td class="py-2 pr-4">{{ $event->organizer->name }}</td>
                                <td class="py-2 pr-4">{{ $event->category->name }}</td>
                                <td class="py-2 pr-4">{{ $event->start_time->format('d/m/Y H:i') }}</td>
                                <td class="py-2 space-y-2">
                                    <form method="POST" action="{{ route('admin.events.approve', $event) }}">
                                        @csrf
                                        <button type="submit" class="text-green-600 underline">Duyệt</button>
                                    </form>

                                    <form method="POST" action="{{ route('admin.events.reject', $event) }}"
                                        class="flex gap-2 items-center">
                                        @csrf
                                        <input type="text" name="reject_reason" placeholder="Lý do từ chối"
                                            class="border-gray-300 rounded-md text-sm" required>
                                        <button type="submit" class="text-red-600 underline">Từ chối</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-gray-500">Không có sự kiện nào chờ duyệt.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>

                <div class="mt-4">
                    {{ $events->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>