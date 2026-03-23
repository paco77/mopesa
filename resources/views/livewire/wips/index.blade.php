<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

    <!-- BOTÓN NUEVO WIP -->
    <button wire:click="create"
        class="w-fit whitespace-nowrap rounded-radius bg-primary border border-primary px-4 py-2 text-center text-xs font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark">
        NUEVO WIP
    </button>

    <!-- BUSCADOR -->
    <div class="flex flex-col md:flex-row gap-4">
        <input type="text" wire:model.live="search" placeholder="Buscar por código de WIP o eje..."
            class="border rounded px-3 py-2 w-full md:w-64 text-xs" />

        <button wire:click="clearFilters" class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 transition text-xs">
            Limpiar
        </button>
    </div>

    <!-- CONTADOR -->
    <div class="text-xs text-gray-500">
        Mostrando {{ $wips->total() }} registros
    </div>

    <!-- TABLA -->
    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs text-on-surface dark:text-on-surface-dark">
            <thead
                class="border-b border-outline bg-surface-alt text-xs text-on-surface-strong dark:border-outline-dark dark:bg-surface-dark-alt dark:text-on-surface-dark-strong">
                <tr>
                    <th class="p-4 cursor-pointer" wire:click="sortBy('id')">
                        ID
                        @if($sortField === 'id')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th class="p-4 cursor-pointer" wire:click="sortBy('wip_code')">
                        WIP CODE
                        @if($sortField === 'wip_code')
                            <span>{{ $sortDirection === 'asc' ? '↑' : '↓' }}</span>
                        @endif
                    </th>
                    <th class="p-4">EJE (CÓDIGO, TAMAÑO, GRADO, ESTADO)</th>
                    <th class="p-4">FABRICANTE EJE</th>
                    <th class="p-4">FECHA FAB.</th>
                    <th scope="col" class="px-2 py-1 text-xs text-center">ACCIONES</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline dark:divide-outline-dark">
                @forelse ($wips as $item)
                    <tr class="even:bg-primary/5 dark:even:bg-primary-dark/10">
                        <td class="px-2 py-1 text-xs">{{ $item->id }}</td>
                        <td class="px-2 py-1 text-xs font-bold">{{ $item->wip_code ?? '—' }}</td>

                        <!-- INFORMACIÓN DEL EJE -->
                        <td class="px-2 py-1 text-xs uppercase">
                            @if($item->axle_code)
                                <div class="font-medium text-primary">{{ $item->axle_code }}</div>
                                <div class="text-[10px] text-gray-500">
                                    {{ $item->axle_size ?? '—' }} | {{ $item->axle_grade ?? '—' }} |
                                    <span class="uppercase">{{ $item->axle_condition ?? '—' }}</span>
                                </div>
                            @else
                                <span class="text-gray-400 italic">Sin datos de eje</span>
                            @endif
                        </td>

                        <td class="px-2 py-1 text-xs uppercase">{{ $item->axle_manufacturer ?? '—' }}</td>
                        <td class="px-2 py-1 text-xs">
                            {{ $item->axle_manufacturing_date ? \Carbon\Carbon::parse($item->axle_manufacturing_date)->format('Y/m') : '—' }}
                        </td>

                        <td class="p-4 text-center whitespace-nowrap space-x-2">
                            <button wire:click="showOrders({{ $item->id }})"
                                class="px-3 py-1 text-xs font-medium text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition">
                                Ver
                            </button>
                            <button wire:click="createOrder({{ $item->id }})"
                                class="px-3 py-1 text-xs font-medium text-white bg-green-500 rounded-lg hover:bg-green-600 transition">
                                Orden
                            </button>
                            <button wire:click="edit({{ $item->id }})"
                                class="px-3 py-1 text-xs font-medium text-white bg-yellow-500 rounded-lg hover:bg-yellow-600 transition">
                                Editar
                            </button>
                            <button wire:click="delete({{ $item->id }})"
                                wire:confirm="¿Estás seguro de que deseas eliminar este Wip?"
                                class="px-3 py-1 text-xs font-medium text-white bg-red-500 rounded-lg hover:bg-red-600 transition">
                                Eliminar
                            </button>
                        </td>
                    </tr>

                    @if($expandedWipId === $item->id)
                        <tr class="bg-gray-50/50 dark:bg-gray-800/30">
                            <td colspan="6" class="p-4 border-l-4 border-blue-500">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between">
                                        <h3 class="text-xs font-bold uppercase text-blue-600 dark:text-blue-400">
                                            Órdenes Asociadas WIP #{{ $item->wip_code }}
                                        </h3>
                                        <button wire:click="closeOrdersModal" class="text-xs text-gray-500 hover:text-red-500">
                                            [CERRAR]
                                        </button>
                                    </div>

                                    <div class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                                        <table class="w-full text-left text-[11px]">
                                            <thead
                                                class="bg-gray-100 dark:bg-gray-800/50 uppercase font-bold text-gray-600 dark:text-gray-400">
                                                <tr>
                                                    <th class="p-2">ID</th>
                                                    <th class="p-2">Tipo</th>
                                                    <th class="p-2">Estado</th>
                                                    <th class="p-2">Fecha</th>
                                                    <th class="p-2">Lado</th>
                                                    <th class="p-2 text-center">Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                                @forelse($item->orders as $order)
                                                    <tr class="hover:bg-blue-50/50 dark:hover:bg-blue-900/10 transition">
                                                        <td class="p-2 font-mono">{{ $order->id }}</td>
                                                        <td class="p-2 uppercase">{{ $order->wheel_type }}</td>
                                                        <td class="p-2 truncate">
                                                            <span
                                                                class="px-1.5 py-0.5 rounded-full text-[10px] bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300">
                                                                {{ $order->status }}
                                                            </span>
                                                        </td>
                                                        <td class="p-2 text-gray-500">{{ $order->created_at->format('d/m/Y H:i') }}
                                                        </td>
                                                        <td class="p-2 uppercase font-medium">{{ $order->wheel_side ?? 'N/A' }}</td>
                                                        <td class="p-2 text-center flex justify-center gap-1">
                                                            <a href="{{ route('orders.show', $order->id) }}" wire:navigate
                                                                class="px-2 py-1 text-[10px] font-medium text-white bg-blue-500 rounded hover:bg-blue-600 transition">
                                                                Ver
                                                            </a>
                                                            @if($order->re_trabajo == 1)
                                                                <button wire:click="openReworkModal({{ $order->id }})"
                                                                    class="px-2 py-1 text-[10px] font-medium text-white bg-orange-500 rounded hover:bg-orange-600 transition">
                                                                    Retrabajo
                                                                </button>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="6" class="p-4 text-center text-gray-400 italic">
                                                            No hay órdenes registradas para este WIP
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center">NO SE ENCONTRARON REGISTROS WIP</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    <!-- MODAL REGISTRAR ORDEN -->
    @if($showRegisterOrderModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div
                class="bg-surface-alt dark:bg-surface-dark-alt w-full max-w-2xl rounded-lg shadow-lg max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center p-4 border-b">
                    <h2 class="text-lg font-semibold uppercase">Registrar Orden para WIP #{{ $wip?->wip_code }}</h2>
                    <button wire:click="closeRegisterOrder" class="text-gray-500 hover:text-red-500 text-xl">✕</button>
                </div>
                <form wire:submit="saveOrder" class="p-6 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-bold uppercase text-gray-500">WIP</label>
                            <input type="text" value="{{ $wip?->wip_code }}" readonly
                                class="border p-2 w-full rounded text-xs bg-gray-100 text-gray-700 font-bold" />
                        </div>

                        <!-- Component Type -->
                        <div>
                            <label class="text-xs font-bold uppercase">Tipo de Componente*</label>
                            <select wire:model.live="orderForm.component_type"
                                class="border p-2 w-full rounded text-xs uppercase">
                                <option value="Rueda">Rueda</option>
                                <option value="Engrane">Engrane</option>
                                <option value="Disco">Disco</option>
                                <option value="Balero">Balero</option>
                            </select>
                            @error('orderForm.component_type') <span class="text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    @if($orderForm['component_type'] === 'Rueda')
                        <!-- Rueda Fields -->
                        <div class="grid grid-cols-2 gap-4 mt-4 p-4 border rounded bg-gray-50 dark:bg-gray-800">
                            <h3 class="col-span-2 text-sm font-bold uppercase mb-2 text-primary">Datos del componente (Rueda)
                            </h3>

                            <div>
                                <label class="text-xs font-bold uppercase">Número / Serial de la rueda*</label>
                                <input type="text" wire:model="orderForm.serial_number"
                                    class="border p-2 w-full rounded text-xs uppercase" />
                                @error('orderForm.serial_number') <span class="text-xs text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">Posición*</label>
                                <select wire:model="orderForm.wheel_side" class="border p-2 w-full rounded text-xs uppercase">
                                    <option value="">Seleccionar Posición</option>
                                    <option value="Izquierda">Izquierda</option>
                                    <option value="Derecha">Derecha</option>
                                </select>
                                @error('orderForm.wheel_side') <span class="text-xs text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">Diámetro actual</label>
                                <input type="text" wire:model="orderForm.size"
                                    class="border p-2 w-full rounded text-xs uppercase" />
                                @error('orderForm.size') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">Perfil</label>
                                <select wire:model="orderForm.clase" class="border p-2 w-full rounded text-xs uppercase">
                                    <option value="">Seleccionar Perfil</option>
                                    <option value="Conico">Conico</option>
                                    <option value="Plano">Plano</option>
                                </select>
                                @error('orderForm.clase') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">Material</label>
                                <input type="text" wire:model="orderForm.design"
                                    class="border p-2 w-full rounded text-xs uppercase" />
                                @error('orderForm.design') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">Fabricante</label>
                                <input type="text" wire:model="orderForm.manufacturer"
                                    class="border p-2 w-full rounded text-xs uppercase" />
                                @error('orderForm.manufacturer') <span class="text-xs text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">Grado</label>
                                <select wire:model="orderForm.grade" class="border p-2 w-full rounded text-xs uppercase">
                                    <option value="">Seleccionar Grado</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                                @error('orderForm.grade') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">¿Incluye engrane integrado?</label>
                                <select wire:model="orderForm.has_gear" class="border p-2 w-full rounded text-xs uppercase">
                                    <option value="Sí">Sí</option>
                                    <option value="No">No</option>
                                </select>
                                @error('orderForm.has_gear') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">¿Incluye disco integrado?</label>
                                <select wire:model="orderForm.has_disc" class="border p-2 w-full rounded text-xs uppercase">
                                    <option value="Sí">Sí</option>
                                    <option value="No">No</option>
                                </select>
                                @error('orderForm.has_disc') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">Condición*</label>
                                <select wire:model="orderForm.condition" class="border p-2 w-full rounded text-xs uppercase">
                                    <option value="Nuevo">Nuevo</option>
                                    <option value="Reacondicionado">Reacondicionado</option>
                                    <option value="Segunda Mano">Segunda Mano</option>
                                </select>
                                @error('orderForm.condition') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>


                            <div>
                                <label class="text-xs font-bold uppercase">Tamaño de Cinta</label>
                                <input type="text" wire:model="orderForm.tape_size"
                                    class="border p-2 w-full rounded text-xs uppercase" />
                                @error('orderForm.tape_size') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">Distancia de Rueda</label>
                                <input type="text" wire:model="orderForm.wheel_distance"
                                    class="border p-2 w-full rounded text-xs uppercase" />
                                @error('orderForm.wheel_distance') <span class="text-xs text-red-600">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                    @else
                        <!-- Engrane / Disco / Balero Fields -->
                        <div class="grid grid-cols-2 gap-4 mt-4 p-4 border rounded bg-gray-50 dark:bg-gray-800">
                            <h3 class="col-span-2 text-sm font-bold uppercase mb-2 text-primary">Datos del componente
                                ({{ $orderForm['component_type'] }})</h3>

                            <div>
                                <label class="text-xs font-bold uppercase">Serial / Número de parte*</label>
                                <input type="text" wire:model="orderForm.serial_number"
                                    class="border p-2 w-full rounded text-xs uppercase" />
                                @error('orderForm.serial_number') <span class="text-xs text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">Diámetro interior</label>
                                <input type="text" wire:model="orderForm.inner_diameter"
                                    class="border p-2 w-full rounded text-xs uppercase" />
                                @error('orderForm.inner_diameter') <span class="text-xs text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">Diámetro exterior</label>
                                <input type="text" wire:model="orderForm.outer_diameter"
                                    class="border p-2 w-full rounded text-xs uppercase" />
                                @error('orderForm.outer_diameter') <span class="text-xs text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">Fabricante</label>
                                <input type="text" wire:model="orderForm.manufacturer"
                                    class="border p-2 w-full rounded text-xs uppercase" />
                                @error('orderForm.manufacturer') <span class="text-xs text-red-600">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase">Condición*</label>
                                <select wire:model="orderForm.condition" class="border p-2 w-full rounded text-xs uppercase">
                                    <option value="Nuevo">Nuevo</option>
                                    <option value="Reacondicionado">Reacondicionado</option>
                                    <option value="Segunda Mano">Segunda Mano</option>
                                </select>
                                @error('orderForm.condition') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    @endif

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="text-xs font-bold uppercase">Presión Mínima</label>
                            <input type="text" wire:model="orderForm.pressure_min"
                                class="border p-2 w-full rounded text-xs uppercase" />
                            @error('orderForm.pressure_min') <span class="text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <div>
                            <label class="text-xs font-bold uppercase">Presión Máxima</label>
                            <input type="text" wire:model="orderForm.pressure_max"
                                class="border p-2 w-full rounded text-xs uppercase" />
                            @error('orderForm.pressure_max') <span class="text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mt-4">
                        <!-- Start Time -->
                        <div>
                            <label class="text-xs font-bold uppercase">Hora de Inicio</label>
                            <input type="datetime-local" wire:model="orderForm.start_time"
                                class="border p-2 w-full rounded text-xs uppercase" />
                            @error('orderForm.start_time') <span class="text-xs text-red-600">{{ $message }}</span>
                            @enderror
                        </div>

                        <!-- Operator -->
                        <div>
                            <label class="text-xs font-bold uppercase">Operador</label>
                            <select wire:model="orderForm.operator" class="border p-2 w-full rounded text-xs uppercase">
                                <option value="">Seleccionar Operador</option>
                                @foreach($operators as $operator)
                                    <option value="{{ $operator->name }}">{{ $operator->name }}</option>
                                @endforeach
                            </select>
                            @error('orderForm.operator') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Comments -->
                    <div class="mt-4">
                        <label class="text-xs font-bold uppercase">Observaciones</label>
                        <textarea wire:model="orderForm.comments" rows="3"
                            class="border p-2 w-full rounded text-xs uppercase"></textarea>
                        @error('orderForm.comments') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                    </div>

                    <!-- INFO PREDETERMINADA (DEBUG/INFO) -->
                    <div class="bg-gray-50 dark:bg-gray-800 p-3 rounded text-[10px] space-y-1 mt-4">
                        <p class="font-bold uppercase text-gray-500">Datos vinculados automáticamente:</p>
                        <p>Eje ID: {{ $wip?->axle_code }}</p>
                        <p>WIP Code: {{ $wip?->wip_code }}</p>
                    </div>

                    <div class="flex justify-end gap-2 mt-4">
                        <button type="button" wire:click="closeRegisterOrder"
                            class="px-4 py-2 text-xs border rounded">Cancelar</button>
                        <button type="submit"
                            class="px-4 py-2 text-xs bg-primary text-white rounded font-bold uppercase">Registrar
                            Orden</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- MODAL CREAR / EDITAR -->
    @if($open)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">
            <div class="bg-surface-alt dark:bg-surface-dark-alt
                        w-full max-w-2xl rounded-lg shadow-lg
                        max-h-[90vh] overflow-y-auto">

                <!-- HEADER -->
                <div class="flex justify-between items-center p-4 border-b">
                    <h2 class="text-lg font-semibold uppercase">
                        {{ $isEdit ? 'Editar Wip #' . $wip?->id : 'Nuevo Wip' }}
                    </h2>
                    <button wire:click="close" class="text-gray-500 hover:text-red-500 text-xl">
                        ✕
                    </button>
                </div>

                <!-- FORM -->
                <form wire:submit="save" class="p-6">

                    <!-- DATOS GENERALES WIP -->
                    <div class="grid grid-cols-1 gap-6 mb-8 border-b pb-6">
                        <div>
                            <label class="text-xs font-bold uppercase">Código WIP</label>
                            <input type="text" wire:model="wip_code" class="border p-2 w-full rounded"
                                placeholder="Código WIP" />
                            @error('wip_code') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- INFORMACIÓN DEL EJE -->
                    <div class="mb-4">
                        <h3 class="text-sm font-bold uppercase mb-4 text-primary flex items-center gap-2">
                            <span class="w-2 h-2 bg-primary rounded-full"></span>
                            Información del Eje
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="text-xs font-bold uppercase">Código Eje</label>
                                <input type="text" wire:model="axle_code" class="border p-2 w-full rounded"
                                    placeholder="Código del eje" />
                                @error('axle_code') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label class="text-xs font-bold uppercase">Tamaño</label>
                                <input type="text" wire:model="axle_size" class="border p-2 w-full rounded"
                                    placeholder="Tamaño" />
                            </div>
                            <div>
                                <label class="text-xs font-bold uppercase">Grado</label>
                                <input type="text" wire:model="axle_grade" class="border p-2 w-full rounded"
                                    placeholder="Grado" />
                            </div>
                            <div>
                                <label class="text-xs font-bold uppercase">Fabricante del Eje</label>
                                <input type="text" wire:model="axle_manufacturer" class="border p-2 w-full rounded"
                                    placeholder="Fabricante" />
                            </div>
                            <div>
                                <label class="text-xs font-bold uppercase">Año / Mes de Fabricación</label>
                                <div class="flex gap-2">
                                    <select wire:model="axle_year" class="border p-2 w-full rounded text-xs">
                                        <option value="">Año</option>
                                        @for($y = date('Y'); $y >= 1990; $y--)
                                            <option value="{{ $y }}">{{ $y }}</option>
                                        @endfor
                                    </select>
                                    <select wire:model="axle_month" class="border p-2 w-full rounded text-xs">
                                        <option value="">Mes</option>
                                        @for($m = 1; $m <= 12; $m++)
                                            <option value="{{ sprintf('%02d', $m) }}">
                                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="text-xs font-bold uppercase">Condición del Eje*</label>
                                <select wire:model="axle_condition" class="border p-2 w-full rounded text-xs uppercase">
                                    <option value="Nuevo">Nuevo</option>
                                    <option value="Reacondicionado">Reacondicionado</option>
                                    <option value="Segunda Mano">Segunda Mano</option>
                                </select>
                                @error('axle_condition') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                            </div>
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