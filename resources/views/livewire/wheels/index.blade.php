
<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

    <!-- BOTÓN NUEVA RUEDA -->
    <button wire:click="create"
        class="w-fit whitespace-nowrap rounded-radius bg-primary border border-primary px-4 py-2 text-center text-xs font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark">
        NUEVA RUEDA
    </button>

    <!-- BUSCADOR -->
    <div class="flex flex-col md:flex-row gap-4">
        <input type="text"
            wire:model.live="search"
            placeholder="Buscar por nombre, tipo o material..."
            class="border rounded px-3 py-2 w-full md:w-64" />

        <button wire:click="clearFilters"
                class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 transition">
            Limpiar
        </button>
    </div>

    <!-- CONTADOR -->
    <div class="text-xs text-gray-500">
        Mostrando {{ $wheels->total() }} registros
    </div>

    <!-- TABLA -->
    <table class="w-full text-left text-xs text-on-surface dark:text-on-surface-dark">
        <thead class="border-b border-outline bg-surface-alt text-xs text-on-surface-strong dark:border-outline-dark dark:bg-surface-dark-alt dark:text-on-surface-dark-strong">
            <tr>
                <th class="p-4 cursor-pointer" wire:click="sortBy('id')">
                    ID
                    @if($sortField === 'id')
                        <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                    @endif
                </th>
                <th class="p-4 cursor-pointer" wire:click="sortBy('codigo')">
                    CÓDIGO
                    @if($sortField === 'codigo')
                        <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                    @endif
                </th>
                <th class="p-4 cursor-pointer" wire:click="sortBy('name')">
                    NOMBRE
                    @if($sortField === 'name')
                        <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                    @endif
                </th>
                <th class="p-4">FABRICANTE</th>
                <th class="p-4 cursor-pointer" wire:click="sortBy('wheel_type')">
                    RUEDA
                    @if($sortField === 'wheel_type')
                        <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                    @endif
                </th>
                <th class="p-4">ESTADO</th>
                <th class="p-4">DIÁMETRO NOM.</th>
                <th class="p-4 text-center">ACCIONES</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline dark:divide-outline-dark">
            @forelse ($wheels as $item)
                <tr wire:key="wheel-row-{{ $item->id }}" class="even:bg-primary/5 dark:even:bg-primary-dark/10">
                    <td class="px-2 py-1 text-xs">{{ $item->id }}</td>
                    <td class="px-2 py-1 text-xs font-bold">{{ $item->codigo ?? '—' }}</td>
                    <td class="px-2 py-1 text-xs">{{ $item->name }}</td>
                    <td class="px-2 py-1 text-xs">{{ $item->manufacturer?->name ?? '—' }}</td>
                    <td class="px-2 py-1 text-xs">{{ $item->wheel_type?? '—' }}</td>
                    <td class="px-2 py-1 text-xs">
                        <span class="px-2 py-1 rounded-full text-[10px] {{ $item->status === 'Activo' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $item->status }}
                        </span>
                    </td>
                    <td class="px-2 py-1 text-xs">{{ $item->diametro_nom ?? '—' }}</td>
                    <td class="p-4 text-center whitespace-nowrap">
                        <button
                            wire:click="show({{ $item->id }})"
                            class="px-3 py-1 text-xs font-medium text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition">
                            Ver
                        </button>
                        <button
                            wire:click="edit({{ $item->id }})"
                            class="px-3 py-1 text-xs font-medium text-white bg-yellow-500 rounded-lg hover:bg-yellow-600 transition">
                            Editar
                        </button>
                        <button
                            wire:click="delete({{ $item->id }})"
                            wire:confirm="¿Estás seguro de que deseas eliminar esta rueda?"
                            class="px-3 py-1 text-xs font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition">
                            Eliminar
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="p-4 text-center">NO SE ENCONTRARON RUEDAS</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="px-2 py-1 text-xs">
        {{ $wheels->links() }}
    </div>

    <!-- MODAL CREAR / EDITAR -->
    @if($open)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-surface-alt dark:bg-surface-dark-alt
                    w-full max-w-2xl rounded-lg shadow-lg
                    max-h-[90vh] overflow-y-auto">

            <!-- HEADER -->
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-lg font-semibold uppercase">
                    {{ $isEdit ? 'Editar Rueda #' . $wheel?->id : 'Nueva Rueda' }}
                </h2>
                <button wire:click="close"
                    class="text-gray-500 hover:text-red-500 text-xl">
                    ✕
                </button>
            </div>

            <!-- FORM -->
            <form wire:submit="save" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- CÓDIGO -->
                    <div>
                        <label class="text-xs font-medium">CÓDIGO</label>
                        <input type="text" wire:model="codigo"
                               class="border p-2 w-full rounded"
                               placeholder="Código de la rueda" />
                        @error('codigo')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- NOMBRE -->
                    <div>
                        <label class="text-xs font-medium">NOMBRE *</label>
                        <input type="text" wire:model="name"
                               class="border p-2 w-full rounded"
                               placeholder="Nombre de la rueda" />
                        @error('name')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- FABRICANTE -->
                    <div>
                        <label class="text-xs font-medium">FABRICANTE</label>
                        <select wire:model="manufacturer_id"
                                class="border p-2 w-full rounded">
                            <option value="">Seleccione...</option>
                            @foreach($manufacturers as $manufacturer)
                                <option value="{{ $manufacturer->id }}">{{ $manufacturer->name }}</option>
                            @endforeach
                        </select>
                        @error('manufacturer_id')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- ESTADO -->
                    <div>
                        <label class="text-xs font-medium">ESTADO</label>
                        <select wire:model="status"
                                class="border p-2 w-full rounded">
                            <option value="Activo">Activo</option>
                            <option value="Inactivo">Inactivo</option>
                        </select>
                        @error('status')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    

                    <!-- RUEDA (wheel_type) -->
                    <div>
                        <label class="text-xs font-medium">RUEDA</label>
                        <select wire:model="wheel_type"
                                class="border p-2 w-full rounded">
                            <option value="">Seleccione...</option>
                            <option value="Estandar">Estandar</option>
                            <option value="Especial">Especial</option>
                        </select>
                    </div>

                    <div class="md:col-span-2 border-t pt-4 mt-2">
                        <h3 class="text-sm font-bold uppercase text-gray-600">Especificaciones Técnicas</h3>
                    </div>

                    <!-- DIÁMETRO NOMINAL -->
                    <div>
                        <label class="text-xs font-medium">DIÁMETRO NOMINAL</label>
                        <input type="text" wire:model="diametro_nom"
                               class="border p-2 w-full rounded"
                               placeholder="Diámetro nominal" />
                    </div>

                    <!-- ANCHO -->
                    <div>
                        <label class="text-xs font-medium">ANCHO (mm)</label>
                        <input type="text" wire:model="ancho"
                               class="border p-2 w-full rounded"
                               placeholder="Ancho" />
                    </div>

                    <!-- MATERIAL -->
                    <div>
                        <label class="text-xs font-medium">MATERIAL</label>
                        <input type="text" wire:model="material"
                               class="border p-2 w-full rounded"
                               placeholder="Material" />
                    </div>

                    <!-- NORMA APLICABLE -->
                    <div>
                        <label class="text-xs font-medium">NORMA APLICABLE</label>
                        <input type="text" wire:model="norma_aplicable"
                               class="border p-2 w-full rounded"
                               placeholder="Norma aplicable" />
                    </div>

                    <!-- CLASE -->
                    <div>
                        <label class="text-xs font-medium">CLASE</label>
                        <input type="text" wire:model="clase"
                               class="border p-2 w-full rounded"
                               placeholder="Clase" />
                    </div>

                    <!-- DISEÑO -->
                    <div>
                        <label class="text-xs font-medium">DISEÑO</label>
                        <input type="text" wire:model="diseno"
                               class="border p-2 w-full rounded"
                               placeholder="Diseño" />
                    </div>

                    <div class="md:col-span-2 border-t pt-4 mt-2">
                        <h3 class="text-sm font-bold uppercase text-gray-600">Características adicionales</h3>
                    </div>

                    <!-- ENGRANE -->
                    <div class="flex items-center gap-2">
                        <input type="checkbox" wire:model="engrane" id="engrane" class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                        <label for="engrane" class="text-xs font-medium">ENGRANE (Sí / No)</label>
                    </div>

                    <!-- DISCO -->
                    <div class="flex items-center gap-2">
                        <input type="checkbox" wire:model="disco" id="disco" class="rounded border-gray-300 text-primary shadow-sm focus:border-primary focus:ring focus:ring-primary focus:ring-opacity-50">
                        <label for="disco" class="text-xs font-medium">DISCO (Sí / No)</label>
                    </div>

                    <!-- OBSERVACIONES -->
                    <div class="md:col-span-2">
                        <label class="text-xs font-medium">OBSERVACIONES</label>
                        <textarea wire:model="observaciones"
                                  class="border p-2 w-full rounded h-24"
                                  placeholder="Observaciones adicionales..."></textarea>
                    </div>

                </div>

                <!-- BOTÓN -->
                <div class="mt-8 flex justify-end">
                    <button type="submit"
                        class="px-6 py-2 rounded bg-primary text-white font-medium hover:opacity-80 transition uppercase">
                        {{ $isEdit ? 'Actualizar' : 'Crear' }}
                    </button>
                </div>
            </form>

        </div>
    </div>
    @endif

    <!-- MODAL VER DETALLES -->
    @if($openShow)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-surface-alt dark:bg-surface-dark-alt
                    w-full max-w-2xl rounded-lg shadow-lg
                    max-h-[90vh] overflow-y-auto">

            <!-- HEADER -->
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-lg font-semibold uppercase">
                    Detalles de Rueda #{{ $wheel?->codigo ?? $wheel?->id }}
                </h2>
                <button wire:click="closeShow"
                    class="text-gray-500 hover:text-red-500 text-xl">
                    ✕
                </button>
            </div>

            <!-- CONTENT -->
            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Código</label>
                        <p class="text-sm font-semibold">{{ $wheel?->codigo ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Nombre</label>
                        <p class="text-sm font-semibold">{{ $wheel?->name ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Fabricante</label>
                        <p class="text-sm font-semibold">{{ $wheel?->manufacturer?->name ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Estado</label>
                        <p class="text-sm font-semibold">
                            <span class="px-2 py-0.5 rounded-full text-[10px] {{ $wheel?->status === 'Activo' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $wheel?->status }}
                            </span>
                        </p>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Rueda</label>
                        <p class="text-sm font-semibold">{{ $wheel?->wheel_type ?? '—' }}</p>
                    </div>

                    <div class="md:col-span-2 border-t pt-4 mt-2">
                        <h3 class="text-sm font-bold uppercase text-gray-600">Especificaciones Técnicas</h3>
                    </div>

                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Diámetro Nominal</label>
                        <p class="text-sm font-semibold">{{ $wheel?->diametro_nom ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Ancho (mm)</label>
                        <p class="text-sm font-semibold">{{ $wheel?->ancho ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Material</label>
                        <p class="text-sm font-semibold">{{ $wheel?->material ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Norma Aplicable</label>
                        <p class="text-sm font-semibold">{{ $wheel?->norma_aplicable ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Clase</label>
                        <p class="text-sm font-semibold">{{ $wheel?->clase ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Diseño</label>
                        <p class="text-sm font-semibold">{{ $wheel?->diseno ?? '—' }}</p>
                    </div>

                    <div class="md:col-span-2 border-t pt-4 mt-2">
                        <h3 class="text-sm font-bold uppercase text-gray-600">Características adicionales</h3>
                    </div>

                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Engrane</label>
                        <p class="text-sm font-semibold">{{ $wheel?->engrane ? 'SÍ' : 'NO' }}</p>
                    </div>
                    <div>
                        <label class="text-[10px] uppercase font-bold text-gray-400">Disco</label>
                        <p class="text-sm font-semibold">{{ $wheel?->disco ? 'SÍ' : 'NO' }}</p>
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-[10px] uppercase font-bold text-gray-400">Observaciones</label>
                        <p class="text-sm font-semibold whitespace-pre-wrap">{{ $wheel?->observaciones ?? '—' }}</p>
                    </div>
                </div>

                <div class="mt-8 flex justify-end">
                    <button wire:click="closeShow"
                        class="px-6 py-2 rounded bg-gray-500 text-white font-medium hover:opacity-80 transition uppercase">
                        Cerrar
                    </button>
                </div>
            </div>

        </div>
    </div>
    @endif

</div>
