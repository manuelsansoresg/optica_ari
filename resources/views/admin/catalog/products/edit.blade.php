<x-admin.layout title="Editar producto">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.28em] text-[#b56b82]">Catálogo visual</p>
            <h1 class="mt-3 text-4xl font-semibold">Editar producto</h1>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('admin.catalog.products.index') }}" class="rounded-full border border-[#f0c8d6] bg-white/80 px-5 py-3 text-sm font-bold uppercase tracking-[0.12em] text-[#8d3759] transition hover:-translate-y-0.5 hover:border-[#c21863] hover:bg-[#fff0f6]">
                Ver productos
            </a>
            <form method="POST" action="{{ route('admin.catalog.products.destroy', $product) }}" onsubmit="return confirm('¿Seguro que deseas eliminar este producto del catálogo? Esta acción no se puede deshacer.')">
                @csrf
                @method('DELETE')
                <button class="rounded-full bg-[#fff0f6] px-5 py-3 text-sm font-bold uppercase tracking-[0.12em] text-[#8d3759]">Eliminar producto</button>
            </form>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.catalog.products.update', $product) }}" enctype="multipart/form-data" class="mt-8 max-w-5xl">
        @csrf
        @method('PUT')
        @include('admin.catalog.products.partials.form', ['submitLabel' => 'Guardar cambios'])
    </form>
</x-admin.layout>
