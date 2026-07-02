<x-admin.layout title="Panel administrativo">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.28em] text-[#b56b82]">Ópticas Ari</p>
            <h1 class="mt-3 text-4xl font-semibold">Panel administrativo</h1>
            <p class="mt-3 max-w-2xl text-[#67545b]">Gestiona el catálogo visual que después se podrá mostrar en la landing.</p>
        </div>
        <a href="{{ route('admin.catalog.products.create') }}" class="rounded-full bg-[#241719] px-6 py-3 text-sm font-bold uppercase tracking-[0.14em] text-white shadow-[0_18px_42px_rgba(35,24,28,0.2)] transition hover:-translate-y-0.5 hover:bg-[#8d3759]">
            Agregar producto
        </a>
    </div>

    <div class="mt-8 grid gap-5 md:grid-cols-3">
        @foreach ([['Total', $productsCount], ['Activos', $activeProductsCount], ['Borradores', $draftProductsCount]] as [$label, $value])
            <article class="rounded-lg border border-[#f0c8d6] bg-white/82 p-6 shadow-[0_22px_65px_rgba(126,57,79,0.08)]">
                <p class="text-sm font-semibold text-[#67545b]">{{ $label }}</p>
                <p class="mt-3 text-4xl font-semibold text-[#c21863]">{{ $value }}</p>
            </article>
        @endforeach
    </div>
</x-admin.layout>
