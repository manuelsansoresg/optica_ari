<x-admin.layout title="Nuevo producto">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div class="max-w-4xl">
            <p class="text-xs font-bold uppercase tracking-[0.28em] text-[#b56b82]">Catálogo visual</p>
            <h1 class="mt-3 text-4xl font-semibold">Agregar producto</h1>
        </div>
        <a href="{{ route('admin.catalog.products.index') }}" class="rounded-full border border-[#f0c8d6] bg-white/80 px-5 py-3 text-sm font-bold uppercase tracking-[0.12em] text-[#8d3759] transition hover:-translate-y-0.5 hover:border-[#c21863] hover:bg-[#fff0f6]">
            Ver productos
        </a>
    </div>

    <form method="POST" action="{{ route('admin.catalog.products.store') }}" enctype="multipart/form-data" class="mt-8 max-w-5xl">
        @csrf
        @include('admin.catalog.products.partials.form', ['submitLabel' => 'Guardar producto'])
    </form>

    @if ($recentProducts->isNotEmpty())
        <section class="mt-10 max-w-5xl rounded-lg border border-[#f0c8d6] bg-white/82 p-5 shadow-[0_22px_65px_rgba(126,57,79,0.08)] sm:p-6">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-[#b56b82]">Listado</p>
                    <h2 class="mt-2 text-2xl font-semibold">Productos recientes</h2>
                </div>
                <a href="{{ route('admin.catalog.products.index') }}" class="text-sm font-bold uppercase tracking-[0.12em] text-[#8d3759]">Ver listado completo</a>
            </div>

            <div class="mt-5 grid gap-3 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($recentProducts as $recentProduct)
                    <article class="flex gap-3 rounded-lg border border-[#f7dde7] bg-[#fff8fa] p-3">
                        <img src="{{ $recentProduct->mainImage?->url ?? asset('images/logo ari.png') }}" alt="{{ $recentProduct->display_title }}" class="size-20 shrink-0 rounded-lg object-cover">
                        <div class="min-w-0 flex-1">
                            <p class="truncate font-semibold">{{ $recentProduct->display_title }}</p>
                            <p class="mt-1 text-sm text-[#67545b]">{{ $recentProduct->category?->name ?? 'Sin categoría' }}</p>
                            <div class="mt-3 flex flex-wrap gap-2">
                                <a href="{{ route('admin.catalog.products.edit', $recentProduct) }}" class="rounded-full border border-[#f0c8d6] bg-white px-4 py-2 text-xs font-bold uppercase tracking-[0.1em] text-[#241719]">Editar</a>
                                <form method="POST" action="{{ route('admin.catalog.products.destroy', $recentProduct) }}" onsubmit="return confirm('¿Seguro que deseas eliminar este producto del catálogo? Esta acción no se puede deshacer.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-full bg-[#fff0f6] px-4 py-2 text-xs font-bold uppercase tracking-[0.1em] text-[#8d3759]">Eliminar</button>
                                </form>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</x-admin.layout>
