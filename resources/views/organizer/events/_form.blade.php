@php($event = $event ?? null)

<div>
    <x-input-label for="title" value="Tên sự kiện" />
    <x-text-input id="title" name="title" type="text" class="mt-1 block w-full"
        :value="old('title', $event->title ?? '')" required />
    <x-input-error :messages="$errors->get('title')" class="mt-2" />
</div>

<div>
    <x-input-label for="category_id" value="Danh mục" />
    <select id="category_id" name="category_id" required
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
        <option value="">-- Chọn danh mục --</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected(old('category_id', $event->category_id ?? '') == $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
</div>

<div>
    <x-input-label for="description" value="Mô tả" />
    <textarea id="description" name="description" rows="4"
        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $event->description ?? '') }}</textarea>
    <x-input-error :messages="$errors->get('description')" class="mt-2" />
</div>

<div>
    <x-input-label for="location" value="Địa điểm" />
    <x-text-input id="location" name="location" type="text" class="mt-1 block w-full"
        :value="old('location', $event->location ?? '')" required />
    <x-input-error :messages="$errors->get('location')" class="mt-2" />
</div>

<div>
    <x-input-label for="start_time" value="Thời gian bắt đầu" />
    <x-text-input id="start_time" name="start_time" type="datetime-local" class="mt-1 block w-full"
        :value="old('start_time', $event?->start_time?->format('Y-m-d\TH:i'))" required />
    <x-input-error :messages="$errors->get('start_time')" class="mt-2" />
</div>

<div>
    <x-input-label for="end_time" value="Thời gian kết thúc" />
    <x-text-input id="end_time" name="end_time" type="datetime-local" class="mt-1 block w-full"
        :value="old('end_time', $event?->end_time?->format('Y-m-d\TH:i'))" required />
    <x-input-error :messages="$errors->get('end_time')" class="mt-2" />
</div>

<div>
    <x-input-label for="cover_image" value="Ảnh bìa (jpg, png, tối đa 2MB)" />
    @if ($event && $event->cover_image)
        <img src="{{ asset('storage/' . $event->cover_image) }}" alt="Ảnh bìa hiện tại"
            class="mt-2 h-32 rounded-md object-cover">
    @endif
    <input id="cover_image" name="cover_image" type="file" accept="image/jpeg,image/png"
        class="mt-1 block w-full text-sm">
    <x-input-error :messages="$errors->get('cover_image')" class="mt-2" />
</div>