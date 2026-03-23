
<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

    <!-- BOTÓN NUEVO USUARIO -->
    <button wire:click="create"
        class="w-fit whitespace-nowrap rounded-radius bg-primary border border-primary px-4 py-2 text-center text-xs font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark">
        NUEVO USUARIO
    </button>

    <!-- BUSCADOR -->
    <div class="flex flex-col md:flex-row gap-4">
        <input type="text"
            wire:model.live="search"
            placeholder="Buscar por nombre o correo..."
            class="border rounded px-3 py-2 w-full md:w-64" />

        <button wire:click="clearFilters"
                class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 transition">
            Limpiar
        </button>
    </div>

    <!-- CONTADOR -->
    <div class="text-xs text-gray-500">
        Mostrando {{ $users->total() }} registros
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
                <th class="p-4 cursor-pointer" wire:click="sortBy('name')">
                    NOMBRE
                    @if($sortField === 'name')
                        <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                    @endif
                </th>
                <th class="p-4 cursor-pointer" wire:click="sortBy('email')">
                    CORREO ELECTRÓNICO
                    @if($sortField === 'email')
                        <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                    @endif
                </th>
                <th class="p-4 cursor-pointer" wire:click="sortBy('created_at')">
                    FECHA DE REGISTRO
                    @if($sortField === 'created_at')
                        <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                    @endif
                </th>
                <th scope="col" class="px-2 py-1 text-xs">ACCIONES</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-outline dark:divide-outline-dark">
            @forelse ($users as $user)
                <tr class="even:bg-primary/5 dark:even:bg-primary-dark/10">
                    <td class="px-2 py-1 text-xs">{{ $user->id }}</td>
                    <td class="px-2 py-1 text-xs">{{ $user->name }}</td>
                    <td class="px-2 py-1 text-xs">{{ $user->email }}</td>
                    <td class="px-2 py-1 text-xs">{{ $user->created_at?->format('d/m/Y H:i') }}</td>
                    <td class="p-4 text-center">
                        <button
                            wire:click="edit({{ $user->id }})"
                            class="px-3 py-1 text-xs font-medium text-white bg-yellow-500 rounded-lg hover:bg-yellow-600 transition">
                            Editar
                        </button>
                        <button
                            wire:click="delete({{ $user->id }})"
                            wire:confirm="¿Estás seguro de que deseas eliminar este usuario?"
                            class="px-3 py-1 text-xs font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition">
                            Eliminar
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="p-4 text-center">NO SE ENCONTRARON USUARIOS</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="px-2 py-1 text-xs">
        {{ $users->links() }}
    </div>

    <!-- MODAL CREAR / EDITAR -->
    @if($open)
    <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-surface-alt dark:bg-surface-dark-alt
                    w-full max-w-lg rounded-lg shadow-lg
                    max-h-[90vh] overflow-y-auto">

            <!-- HEADER -->
            <div class="flex justify-between items-center p-4 border-b">
                <h2 class="text-lg font-semibold uppercase">
                    {{ $isEdit ? 'Editar Usuario #' . $userId : 'Nuevo Usuario' }}
                </h2>
                <button wire:click="close"
                    class="text-gray-500 hover:text-red-500 text-xl">
                    ✕
                </button>
            </div>

            <!-- FORM -->
            <form wire:submit="save" class="p-6">
                <div class="grid grid-cols-1 gap-6">

                    <!-- NOMBRE -->
                    <div>
                        <label class="text-xs font-medium">NOMBRE *</label>
                        <input type="text" wire:model="name"
                               class="border p-2 w-full rounded"
                               placeholder="Nombre del usuario" />
                        @error('name')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- CORREO -->
                    <div>
                        <label class="text-xs font-medium">CORREO ELECTRÓNICO *</label>
                        <input type="email" wire:model="email"
                               class="border p-2 w-full rounded"
                               placeholder="correo@ejemplo.com" />
                        @error('email')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- CONTRASEÑA -->
                    <div>
                        <label class="text-xs font-medium">
                            CONTRASEÑA {{ $isEdit ? '(dejar vacío para no cambiar)' : '*' }}
                        </label>
                        <input type="password" wire:model="password"
                               class="border p-2 w-full rounded"
                               placeholder="••••••" />
                        @error('password')
                            <span class="text-xs text-red-600">{{ $message }}</span>
                        @enderror
                    </div>

                    <!-- CONFIRMAR CONTRASEÑA -->
                    <div>
                        <label class="text-xs font-medium">CONFIRMAR CONTRASEÑA</label>
                        <input type="password" wire:model="password_confirmation"
                               class="border p-2 w-full rounded"
                               placeholder="••••••" />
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
