
<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

    <!-- BOTÓN NUEVO FABRICANTE -->
    <button wire:click="create"
        class="w-fit whitespace-nowrap rounded-radius bg-primary border border-primary px-4 py-2 text-center text-xs font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark">
        NUEVO FABRICANTE
    </button>

    <!-- BUSCADOR -->
    <div class="flex flex-col md:flex-row gap-4">
        <input type="text"
            wire:model.live="search"
            placeholder="Buscar por nombre, código, correo o contacto..."
            class="border rounded px-3 py-2 w-full md:w-64" />

        <button wire:click="clearFilters"
                class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 transition">
            Limpiar
        </button>
    </div>

    <!-- CONTADOR -->
    <div class="text-xs text-gray-500">
        Mostrando {{ $manufacturers->total() }} registros
    </div>

    <!-- TABLA -->
    <div class="overflow-x-auto">
    <table class="w-full text-left text-xs text-on-surface dark:text-on-surface-dark">
        <thead class="border-b border-outline bg-surface-alt text-xs text-on-surface-strong dark:border-outline-dark dark:bg-surface-dark-alt dark:text-on-surface-dark-strong">
            <tr>
                <th class="p-4 cursor-pointer" wire:click="sortBy('id')">
                    ID
                    @if($sortField === 'id')
                        <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                    @endif
                </th>
                <th class="p-4 cursor-pointer" wire:click="sortBy('code')">
                    CÓDIGO
                    @if($sortField === 'code')
                        <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                    @endif
                </th>
                <th class="p-4 cursor-pointer" wire:click="sortBy('name')">
                    NOMBRE
                    @if($sortField === 'name')
                        <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                    @endif
                </th>
                <th class="p-4 cursor-pointer" wire:click="sortBy('email')">
                    CORREO
                    @if($sortField === 'email')
                        <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                    @endif
                </th>
                <th class="p-4">CONTACTO</th>
                <th class="p-4">TELÉFONO</th>
                <th class="p-4">TIPO</th>
                <th class="p-4">PAÍS</th>
                <th class="p-4">ESTADO</th>
                <th class="p-4">NORMAS</th>
                <th class="p-4">CERTIFICACIONES</th>
                <th class="p-4 cursor-pointer" wire:click="sortBy('created_at')">
                    FECHA
                    @if($sortField === 'created_at')
                        <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                    @endif
                </th>
                <th scope="col" class="px-2 py-1 text-xs">ACCIONES</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline dark:divide-outline-dark">
            @forelse ($manufacturers as $fab)
                <tr class="even:bg-primary/5 dark:even:bg-primary-dark/10">
                    <td class="px-2 py-1 text-xs">{{ $fab->id }}</td>
                    <td class="px-2 py-1 text-xs">{{ $fab->code }}</td>
                    <td class="px-2 py-1 text-xs">{{ $fab->name }}</td>
                    <td class="px-2 py-1 text-xs">{{ $fab->email ?? '—' }}</td>
                    <td class="px-2 py-1 text-xs">{{ $fab->contact ?? '—' }}</td>
                    <td class="px-2 py-1 text-xs">{{ $fab->phone ?? '—' }}</td>
                    <td class="px-2 py-1 text-xs">{{ $fab->type ?? '—' }}</td>
                    <td class="px-2 py-1 text-xs">{{ $fab->country ?? '—' }}</td>
                    <td class="px-2 py-1 text-xs">{{ $fab->state ?? '—' }}</td>
                    <td class="px-2 py-1 text-xs">{{ $fab->norms ?? '—' }}</td>
                    <td class="px-2 py-1 text-xs">{{ $fab->certifications ?? '—' }}</td>
                    <td class="px-2 py-1 text-xs">{{ $fab->created_at?->format('d/m/Y') }}</td>
                    <td class="p-4 text-center whitespace-nowrap">
                        <button
                            wire:click="edit({{ $fab->id }})"
                            class="px-3 py-1 text-xs font-medium text-white bg-yellow-500 rounded-lg hover:bg-yellow-600 transition">
                            Editar
                        </button>
                        <button
                            wire:click="delete({{ $fab->id }})"
                            wire:confirm="¿Estás seguro de que deseas eliminar este fabricante?"
                            class="px-3 py-1 text-xs font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition">
                            Eliminar
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="13" class="p-4 text-center">NO SE ENCONTRARON FABRICANTES</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>

    <div class="px-2 py-1 text-xs">
        {{ $manufacturers->links() }}
    </div>

    <!-- MODAL CREAR / EDITAR -->
    @if($open)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-surface-alt dark:bg-surface-dark-alt
                    w-full max-w-4xl rounded-lg shadow-lg
                    max-h-[90vh] overflow-y-auto">

            <!-- HEADER -->
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-lg font-semibold uppercase">
                    {{ $isEdit ? 'Editar Fabricante #' . $manufacturer?->id : 'Nuevo Fabricante' }}
                </h2>
                <button wire:click="close"
                    class="text-gray-500 hover:text-red-500 text-xl">
                    ✕
                </button>
            </div>

            <!-- FORM -->
            <form wire:submit="save" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    <!-- CÓDIGO -->
                    <div>
                        <label class="text-xs font-medium">CÓDIGO *</label>
                        <input type="text" wire:model="code"
                               class="border p-2 w-full rounded"
                               placeholder="Código" />
                        @error('code')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- NOMBRE -->
                    <div>
                        <label class="text-xs font-medium">NOMBRE *</label>
                        <input type="text" wire:model="name"
                               class="border p-2 w-full rounded"
                               placeholder="Nombre del fabricante" />
                        @error('name')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- CORREO -->
                    <div>
                        <label class="text-xs font-medium">CORREO</label>
                        <input type="email" wire:model="email"
                               class="border p-2 w-full rounded"
                               placeholder="correo@ejemplo.com" />
                        @error('email')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- CONTACTO -->
                    <div>
                        <label class="text-xs font-medium">CONTACTO</label>
                        <input type="text" wire:model="contact"
                               class="border p-2 w-full rounded"
                               placeholder="Nombre de contacto" />
                    </div>

                    <!-- TELÉFONO -->
                    <div>
                        <label class="text-xs font-medium">TELÉFONO</label>
                        <input type="text" wire:model="phone"
                               class="border p-2 w-full rounded"
                               placeholder="Teléfono" />
                    </div>

                    <!-- TIPO -->
                    <div>
                        <label class="text-xs font-medium">TIPO</label>
                        <input type="text" wire:model="type"
                               class="border p-2 w-full rounded"
                               placeholder="Tipo" />
                    </div>

                    <!-- PAÍS -->
                    <div>
                        <label class="text-xs font-medium">PAÍS</label>
                        <input type="text" wire:model="country"
                               class="border p-2 w-full rounded"
                               placeholder="País" />
                    </div>

                    <!-- ESTADO -->
                    <div>
                        <label class="text-xs font-medium">ESTADO</label>
                        <input type="text" wire:model="state"
                               class="border p-2 w-full rounded"
                               placeholder="Estado" />
                    </div>

                    <!-- NORMAS -->
                    <div>
                        <label class="text-xs font-medium">NORMAS</label>
                        <input type="text" wire:model="norms"
                               class="border p-2 w-full rounded"
                               placeholder="Normas" />
                    </div>

                    <!-- CERTIFICACIONES -->
                    <div>
                        <label class="text-xs font-medium">CERTIFICACIONES</label>
                        <input type="text" wire:model="certifications"
                               class="border p-2 w-full rounded"
                               placeholder="Certificaciones" />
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

</div>
