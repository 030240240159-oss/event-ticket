<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sự kiện của tôi</h2>
            <a href="{{ route('organizer.events.create') }}"
                class="px-4 py-2 bg-gray-800 text-white rounded-md text-sm">Tạo sự kiện</a>
        </div>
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
                            <th class="py-2 pr-4">Danh mục</th>
                            <th class="py-2 pr-4">Bắt đầu</th>
                            <th class="py-2 pr-4">Trạng thái</th>
                            <th class="py-2">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($events as $event)
                            <tr class="border-b">
                                <td class="py-2 pr-4">{{ $event->title }}</td>
                                <td class="py-2 pr-4">{{ $event->category->name }}</td>
                                <td class="py-2 pr-4">{{ $event->start_time->format('d/m/Y H:i') }}</td>
                                <td class="py-2 pr-4">{{ $event->status }}</td>
                                <td class="py-2 flex gap-3">
                                    <a href="{{ route('organizer.events.edit', $event) }}" class="text-blue-600 underline">Sửa</a>
                                    <form method="POST" action="{{ route('organizer.events.destroy', $event) }}"
                                        onsubmit="return confirm('Xóa sự kiện này?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 underline">Xóa</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-4 text-center text-gray-500">Chưa có sự kiện nào.</td>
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