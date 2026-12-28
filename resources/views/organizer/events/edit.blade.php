<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Sửa sự kiện</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow sm:rounded-lg">
                <form method="POST" action="{{ route('organizer.events.update', $event) }}"
                    enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')
                    @include('organizer.events._form')

                    <div class="flex items-center gap-4">
                        <x-primary-button>Cập nhật</x-primary-button>
                        <a href="{{ route('organizer.events.index') }}" class="text-sm text-gray-600 underline">Quay lại</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>