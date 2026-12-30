<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Thêm loại vé cho: {{ $event->title }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            @if (session('error'))
                <div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ session('error') }}</div>
            @endif

            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('organizer.ticket-types.store', $event) }}" class="space-y-6">
                    @csrf
                    @include('organizer.ticket-types._form')

                    <div class="flex items-center gap-4">
                        <x-primary-button>Lưu loại vé</x-primary-button>
                        <a href="{{ route('organizer.events.index') }}" class="text-sm text-gray-600 underline">Quay lại</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>