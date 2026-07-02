<section class="rounded-lg border border-[#f0c8d6] bg-white/82 p-5 shadow-[0_22px_65px_rgba(126,57,79,0.08)] sm:p-6">
    <div class="grid gap-6">
        <div class="grid gap-3 text-sm font-semibold" x-data="imagePicker">
            <span>Imágenes del producto {{ $product->exists ? '(opcional)' : '(obligatorio)' }}</span>
            <label class="group relative grid min-h-40 cursor-pointer place-items-center rounded-lg border border-dashed border-[#e7a8be] bg-[#fff7fa] px-5 py-6 text-center transition hover:border-[#c21863] hover:bg-[#fff0f6]">
                <input name="images[]" type="file" multiple accept="image/jpeg,image/png,image/webp" class="absolute h-px w-px overflow-hidden opacity-0" @change="preview($event)">
                <span class="grid place-items-center gap-3">
                    <span class="grid size-12 place-items-center rounded-full bg-white text-[#c21863] shadow-[0_14px_34px_rgba(194,24,99,0.14)]">
                        <svg aria-hidden="true" viewBox="0 0 24 24" class="size-6" fill="none" stroke="currentColor" stroke-width="1.7">
                            <path d="M12 5v14M5 12h14"></path>
                        </svg>
                    </span>
                    <span class="text-base font-semibold text-[#241719]">Seleccionar imágenes</span>
                    <span class="max-w-md text-xs font-normal leading-5 text-[#8a747b]">Haz clic aquí para adjuntar una o varias fotos del producto. JPG, PNG o WEBP, máximo 4MB.</span>
                </span>
            </label>
            <div x-show="files.length" x-cloak class="grid gap-3">
                <p class="text-xs font-bold uppercase tracking-[0.16em] text-[#b56b82]" x-text="`${files.length} imagen(es) seleccionada(s)`"></p>
                <div class="grid gap-3 sm:grid-cols-2">
                    <template x-for="file in files" :key="file.name">
                        <div class="flex items-center gap-3 rounded-lg border border-[#f0c8d6] bg-white p-3">
                            <img :src="file.url" :alt="file.name" class="size-16 rounded-md object-cover">
                            <span class="truncate text-sm font-semibold text-[#67545b]" x-text="file.name"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        @if ($product->exists)
            <div>
                <p class="text-sm font-semibold">Imágenes actuales</p>
                <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($product->images as $image)
                        <article class="rounded-lg border border-[#f0c8d6] bg-white p-3">
                            @if ($image->existsOnDisk())
                                <img src="{{ $image->url }}" alt="{{ $image->alt_text }}" class="h-32 w-full rounded-md object-cover">
                            @else
                                <div class="grid h-32 place-items-center rounded-md border border-dashed border-[#e7a8be] bg-[#fff7fa] px-4 text-center">
                                    <span class="text-xs leading-5 text-[#8a747b]">Archivo no encontrado. Puedes eliminar este registro y subir la imagen otra vez.</span>
                                </div>
                            @endif
                            <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                <span class="text-sm text-[#67545b]">
                                    {{ $image->is_main ? 'Imagen principal' : 'Imagen adicional' }}
                                </span>
                                <button
                                    type="submit"
                                    name="_method"
                                    value="DELETE"
                                    formaction="{{ route('admin.catalog.products.images.destroy', [$product, $image]) }}"
                                    formmethod="POST"
                                    onclick="return confirm('¿Seguro que deseas eliminar esta imagen? Esta acción no se puede deshacer.')"
                                    class="text-sm font-semibold text-[#8d3759] underline decoration-[#f0c8d6] underline-offset-4 transition hover:text-[#c21863]"
                                >
                                    Eliminar
                                </button>
                            </div>
                        </article>
                    @endforeach
                </div>
                <p class="mt-2 text-xs text-[#8a747b]">No puedes dejar el producto sin imágenes.</p>
            </div>
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <label class="grid gap-2 text-sm font-semibold">
                Título
                <input name="title" value="{{ old('title', $product->title) }}" maxlength="160" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
                <span class="text-xs font-normal text-[#8a747b]">Opcional. Si lo dejas vacío se mostrará como Modelo disponible.</span>
            </label>
            <label class="grid gap-2 text-sm font-semibold">
                Categoría
                <select name="category_id" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
                    <option value="">Sin categoría</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('category_id', $product->category_id) === (string) $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>
            <label class="grid gap-2 text-sm font-semibold md:col-span-2">
                Descripción corta
                <textarea name="description" rows="3" class="rounded-lg border border-[#f0c8d6] px-4 py-3">{{ old('description', $product->description) }}</textarea>
            </label>
            <label class="grid gap-2 text-sm font-semibold">
                Precio
                <input name="price" type="number" min="0" step="0.01" value="{{ old('price', $product->price) }}" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
                <span class="text-xs font-normal text-[#8a747b]">Opcional. Puede variar según graduación o tratamiento.</span>
            </label>
            <label class="grid gap-2 text-sm font-semibold">
                Orden
                <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $product->sort_order ?? 0) }}" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
            </label>
            <label class="flex items-start gap-3 text-sm md:col-span-2">
                <input name="show_price" type="checkbox" value="1" class="mt-1" @checked(old('show_price', $product->show_price))>
                <span><strong>Mostrar precio en el catálogo</strong><br><span class="text-[#8a747b]">Actívalo solo si quieres mostrar el precio públicamente.</span></span>
            </label>
            <label class="grid gap-2 text-sm font-semibold">
                Badge
                <input name="badge" list="badge-options" value="{{ old('badge', $product->badge) }}" maxlength="50" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
                <datalist id="badge-options">
                    <option value="Nuevo">
                    <option value="Disponible">
                    <option value="Promoción">
                    <option value="Más vendido">
                    <option value="Últimas piezas">
                </datalist>
            </label>
            <label class="grid gap-2 text-sm font-semibold">
                Estado
                <select name="status" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(old('status', $product->status ?? 'active') === $status)>{{ __('catalog.status.'.$status) }}</option>
                    @endforeach
                </select>
            </label>
            <label class="flex items-center gap-3 text-sm font-semibold md:col-span-2">
                <input name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $product->is_featured))>
                Destacado
            </label>
            <label class="grid gap-2 text-sm font-semibold md:col-span-2">
                Mensaje personalizado de WhatsApp
                <input name="whatsapp_message" value="{{ old('whatsapp_message', $product->whatsapp_message) }}" maxlength="255" class="rounded-lg border border-[#f0c8d6] px-4 py-3">
                <span class="text-xs font-normal text-[#8a747b]">Opcional. Si lo dejas vacío se generará un mensaje automático.</span>
            </label>
        </div>
    </div>
</section>

<div class="mt-6 flex flex-col gap-3 sm:flex-row">
    <button type="submit" class="rounded-full bg-[#241719] px-6 py-3 text-sm font-bold uppercase tracking-[0.14em] text-white shadow-[0_18px_42px_rgba(35,24,28,0.2)] transition hover:-translate-y-0.5 hover:bg-[#8d3759]">{{ $submitLabel }}</button>
    <button type="submit" name="save_as_draft" value="1" class="rounded-full border border-[#f0c8d6] bg-white px-6 py-3 text-sm font-bold uppercase tracking-[0.14em] transition hover:-translate-y-0.5 hover:border-[#c21863] hover:bg-[#fff0f6]">Guardar como borrador</button>
    <a href="{{ route('admin.catalog.products.index') }}" class="rounded-full px-6 py-3 text-center text-sm font-bold uppercase tracking-[0.14em] text-[#67545b]">Cancelar</a>
</div>
