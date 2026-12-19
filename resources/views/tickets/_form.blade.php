@csrf

<div>
    <label for="category_id">Kategori</label>
    <select id="category_id" name="category_id">
        <option value="">Pilih kategori</option>
        @foreach ($categories as $category)
            <option value="{{ $category->id }}"
                @selected((string) old('category_id', $ticket->category_id) === (string) $category->id)>
                {{ $category->name }}
            </option>
        @endforeach
    </select>
    @error('category_id')
        <div>{{ $message }}</div>
    @enderror
</div>

<div>
    <label for="title">Judul</label>
    <input type="text" id="title" name="title"
        value="{{ old('title', $ticket->title) }}" maxlength="120">
    @error('title')
        <div>{{ $message }}</div>
    @enderror
</div>

<div>
    <label for="description">Deskripsi</label>
    <textarea id="description" name="description" maxlength="2000">{{ old('description', $ticket->description) }}</textarea>
    @error('description')
        <div>{{ $message }}</div>
    @enderror
</div>

<div>
    <label for="priority">Prioritas</label>
    <select id="priority" name="priority">
        @foreach (['low', 'medium', 'high'] as $priority)
            <option value="{{ $priority }}" @selected(old('priority', $ticket->priority) === $priority)>
                {{ $priority }}
            </option>
        @endforeach
    </select>
    <p>low = rendah, medium = sedang, high = tinggi.</p>
    @error('priority')
        <div>{{ $message }}</div>
    @enderror
</div>

@if ($ticket->exists)
    <div>
        <label for="status">Status</label>
        <select id="status" name="status">
            @foreach (['open', 'in_progress', 'resolved'] as $status)
                <option value="{{ $status }}" @selected(old('status', $ticket->status) === $status)>
                    {{ $status }}
                </option>
            @endforeach
        </select>
        @error('status')
            <div>{{ $message }}</div>
        @enderror
    </div>
@endif

<button type="submit">Simpan</button>
