<x-admin.layout title="Productos del catálogo">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.28em] text-[#b56b82]">Catálogo visual</p>
            <h1 class="mt-3 text-4xl font-semibold">Productos</h1>
        </div>
        <a href="{{ route('admin.catalog.products.create') }}" class="rounded-full bg-[#241719] px-6 py-3 text-sm font-bold uppercase tracking-[0.14em] text-white shadow-[0_18px_42px_rgba(35,24,28,0.2)] transition hover:-translate-y-0.5 hover:bg-[#8d3759]">
            Agregar producto
        </a>
    </div>

    <form method="GET" class="mt-8 grid gap-3 rounded-lg border border-[#f0c8d6] bg-white/78 p-4 shadow-sm md:grid-cols-6">
        <input name="search" value="{{ request('search') }}" placeholder="Buscar título o descripción" class="rounded-lg border border-[#f0c8d6] px-4 py-3 md:col-span-2">
        <select name="category_id" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
            <option value="">Todas las categorías</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected((string) request('category_id') === (string) $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
            <option value="">Todos los estados</option>
            @foreach ($statuses as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ __('catalog.status.'.$status) }}</option>
            @endforeach
        </select>
        <select name="sort" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
            <option value="latest" @selected(request('sort', 'latest') === 'latest')>Más recientes</option>
            <option value="oldest" @selected(request('sort') === 'oldest')>Más antiguos</option>
            <option value="custom" @selected(request('sort') === 'custom')>Orden personalizado</option>
            <option value="featured" @selected(request('sort') === 'featured')>Destacados primero</option>
        </select>
        <button class="rounded-lg bg-[#241719] px-5 py-3 text-sm font-bold uppercase tracking-[0.12em] text-white">Filtrar</button>
    </form>

    @if ($products->isEmpty())
        <section class="mt-8 rounded-lg border border-[#f0c8d6] bg-white/82 p-10 text-center">
            <p class="text-lg font-semibold">Todavía no hay productos en el catálogo.</p>
            <a href="{{ route('admin.catalog.products.create') }}" class="mt-6 inline-flex rounded-full bg-[#241719] px-6 py-3 text-sm font-bold uppercase tracking-[0.14em] text-white">Agregar primer producto</a>
        </section>
    @else
        <div class="mt-8 overflow-hidden rounded-lg border border-[#f0c8d6] bg-white/82 shadow-[0_22px_65px_rgba(126,57,79,0.08)]">
            <div class="hidden grid-cols-[88px_1.2fr_1fr_0.7fr_0.8fr_0.7fr_0.7fr_1fr] gap-4 border-b border-[#f0c8d6] px-5 py-3 text-xs font-bold uppercase tracking-[0.14em] text-[#8a747b] lg:grid">
                <span>Imagen</span>
                <span>Título</span>
                <span>Categoría</span>
                <span>Precio</span>
                <span>Estado</span>
                <span>Destacado</span>
                <span>Orden</span>
                <span>Acciones</span>
            </div>
            @foreach ($products as $product)
                <article class="grid gap-4 border-b border-[#f7dde7] px-5 py-5 last:border-b-0 lg:grid-cols-[88px_1.2fr_1fr_0.7fr_0.8fr_0.7fr_0.7fr_1fr] lg:items-center">
                    <img src="{{ $product->mainImage?->url ?? asset('images/logo ari.png') }}" alt="{{ $product->display_title }}" class="size-20 rounded-lg object-cover">
                    <div>
                        <p class="font-semibold">{{ $product->display_title }}</p>
                        @if ($product->badge)
                            <span class="mt-2 inline-flex rounded-full bg-[#fff0f6] px-3 py-1 text-xs font-bold text-[#c21863]">{{ $product->badge }}</span>
                        @endif
                    </div>
                    <p class="text-sm text-[#67545b]">{{ $product->category?->name ?? 'Sin categoría' }}</p>
                    <p class="text-sm font-semibold">{{ $product->display_price }}</p>
                    <span class="w-fit rounded-full bg-[#fff0f6] px-3 py-1 text-xs font-bold text-[#8d3759]">{{ __('catalog.status.'.$product->status) }}</span>
                    <p class="text-sm">{{ $product->is_featured ? 'Sí' : 'No' }}</p>
                    <p class="text-sm">{{ $product->sort_order }}</p>
                    <div class="flex flex-wrap gap-2">
                        <a href="{{ route('admin.catalog.products.edit', $product) }}" class="rounded-full border border-[#f0c8d6] px-4 py-2 text-sm font-semibold">Editar</a>
                        <form method="POST" action="{{ route('admin.catalog.products.destroy', $product) }}" onsubmit="return confirm('¿Seguro que deseas eliminar este producto del catálogo? Esta acción no se puede deshacer.')">
                            @csrf
                            @method('DELETE')
                            <button class="rounded-full bg-[#fff0f6] px-4 py-2 text-sm font-semibold text-[#8d3759]">Eliminar</button>
                        </form>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    @endif
</x-admin.layout>
