<x-admin.layout title="Categorías del catálogo">
    <div>
        <p class="text-xs font-bold uppercase tracking-[0.28em] text-[#b56b82]">Catálogo visual</p>
        <h1 class="mt-3 text-4xl font-semibold">Categorías</h1>
    </div>

    <form method="POST" action="{{ route('admin.catalog.categories.store') }}" class="mt-8 grid gap-3 rounded-lg border border-[#f0c8d6] bg-white/82 p-5 md:grid-cols-[1fr_1fr_140px_120px]">
        @csrf
        <input name="name" placeholder="Nombre" required class="rounded-lg border border-[#f0c8d6] px-4 py-3">
        <input name="description" placeholder="Descripción opcional" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
        <input name="sort_order" type="number" min="0" placeholder="Orden" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
        <label class="flex items-center gap-2 text-sm"><input name="is_active" type="checkbox" value="1" checked> Activa</label>
        <button class="rounded-full bg-[#241719] px-5 py-3 text-sm font-bold uppercase tracking-[0.14em] text-white md:col-span-4">Agregar categoría</button>
    </form>

    <div class="mt-8 grid gap-4">
        @foreach ($categories as $category)
            <form method="POST" action="{{ route('admin.catalog.categories.update', $category) }}" class="grid gap-3 rounded-lg border border-[#f0c8d6] bg-white/82 p-5 md:grid-cols-[1fr_1fr_120px_110px_auto_auto] md:items-center">
                @csrf
                @method('PUT')
                <input name="name" value="{{ $category->name }}" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
                <input name="description" value="{{ $category->description }}" placeholder="Descripción" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
                <input name="sort_order" type="number" min="0" value="{{ $category->sort_order }}" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
                <label class="flex items-center gap-2 text-sm"><input name="is_active" type="checkbox" value="1" @checked($category->is_active)> Activa</label>
                <button class="rounded-full border border-[#d6a548] px-4 py-2 text-sm font-semibold">Guardar</button>
                <span class="text-sm text-[#8a747b]">{{ $category->products_count }} productos</span>
            </form>
        @endforeach
    </div>
</x-admin.layout>
