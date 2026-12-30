<div>
    <x-input-label for="name" value="Tên loại vé" />
    <x-text-input id="name" name="name" type="text" class="mt-1 block w-full"
        :value="old('name', $ticketType->name ?? '')" required />
    <x-input-error :messages="$errors->get('name')" class="mt-2" />
</div>

<div>
    <x-input-label for="price" value="Giá (VNĐ, nhập 0 nếu miễn phí)" />
    <x-text-input id="price" name="price" type="number" min="0" step="1" class="mt-1 block w-full"
        :value="old('price', isset($ticketType) ? (int) $ticketType->price : 0)" required />
    <x-input-error :messages="$errors->get('price')" class="mt-2" />
</div>

<div>
    <x-input-label for="quantity" value="Số lượng" />
    <x-text-input id="quantity" name="quantity" type="number" min="1" step="1" class="mt-1 block w-full"
        :value="old('quantity', $ticketType->quantity ?? '')" required />
    <x-input-error :messages="$errors->get('quantity')" class="mt-2" />
</div>

<div>
    <x-input-label for="sale_start" value="Bắt đầu mở bán" />
    <x-text-input id="sale_start" name="sale_start" type="datetime-local" class="mt-1 block w-full"
        :value="old('sale_start', isset($ticketType) ? $ticketType->sale_start->format('Y-m-d\TH:i') : '')" required />
    <x-input-error :messages="$errors->get('sale_start')" class="mt-2" />
</div>

<div>
    <x-input-label for="sale_end" value="Kết thúc mở bán" />
    <x-text-input id="sale_end" name="sale_end" type="datetime-local" class="mt-1 block w-full"
        :value="old('sale_end', isset($ticketType) ? $ticketType->sale_end->format('Y-m-d\TH:i') : '')" required />
    <x-input-error :messages="$errors->get('sale_end')" class="mt-2" />
</div>