
<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">
        <a href="{{ route('orders.create') }}"wire:navigate class="w-fit whitespace-nowrap rounded-radius bg-primary border border-primary px-4 py-2 text-center text-xs font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark" role="button">
            NUEVA ORDEN
        </a>

         <div class="flex flex-col md:flex-row gap-4">

            <!-- BUSCADOR -->
            <input type="text"
                wire:model.live="search"
                placeholder="Buscar..."
                class="border rounded px-3 py-2 w-full md:w-64" />

            <!-- FILTRO STATUS -->
            <select wire:model.live="statusFilter"
                    class="border rounded px-3 py-2 w-full md:w-56">
                <option value="">Todos los estados</option>
                <option value="PENDIENTE">PENDIENTE</option>
                <option value="EN PROCESO">EN PROCESO</option>
                <option value="FINALIZA CORRECTA">FINALIZA CORRECTA</option>
                <option value="FINALIZA CON INCIDENCIA">FINALIZA CON INCIDENCIA</option>
            </select>

            <!-- LIMPIAR -->
            <button wire:click="clearFilters"
                    class="px-4 py-2 bg-gray-200 rounded hover:bg-gray-300 transition">
                Limpiar
            </button>

        </div>

        <!-- CONTADOR -->
        <div class="text-xs text-gray-500">
            Mostrando {{ $orders->total() }} registros
        </div>
        
        <table class="w-full text-left text-xs text-on-surface dark:text-on-surface-dark">
            <thead class="border-b border-outline bg-surface-alt text-xs text-on-surface-strong dark:border-outline-dark dark:bg-surface-dark-alt dark:text-on-surface-dark-strong">
                <tr>
                    <th class="p-4 cursor-pointer"
                        wire:click="sortBy('id')">
                        ID
                        @if($sortField === 'id')
                            <span>
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            </span>
                        @endif
                    </th>
                    <th class="p-4 cursor-pointer"
                        wire:click="sortBy('status')">
                        ESTADO
                        @if($sortField === 'status')
                            <span>
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            </span>
                        @endif
                    </th>
                    <th scope="col" class="px-2 py-1 text-xs">WIP</th>
                    <th scope="col" class="px-2 py-1 text-xs">PRESIÓN MÍNIMA (min pressure)</th>
                    <th scope="col" class="px-2 py-1 text-xs">PRESIÓN MÁXIMA(max pressure)</th>
                    <th scope="col" class="px-2 py-1 text-xs">DISEÑO (design)</th>
                    <th scope="col" class="px-2 py-1 text-xs">CLASE (class)</th>
                    <th class="p-4 cursor-pointer"
                        wire:click="sortBy('serial_number')">
                        NÚMERO SERIAL (serial num)
                        @if($sortField === 'serial_number')
                            <span>
                                {{ $sortDirection === 'asc' ? '↑' : '↓' }}
                            </span>
                        @endif
                    <th scope="col" class="px-2 py-1 text-xs">IDENTIFICADOR DE LA RUEDA (wheel identifier)</th>
                    <th scope="col" class="px-2 py-1 text-xs">TAMAÑO DE LA CINTA (tape size)</th>
                    <th scope="col" class="px-2 py-1 text-xs">DISTANCIA ENTRE RUEDAS (wheel distance)</th>
                    <th scope="col" class="px-2 py-1 text-xs">IDENTIFICADOR DEL EJE (axle id)</th>
                    <th scope="col" class="px-2 py-1 text-xs">TAMAÑO (size)</th>
                    <th scope="col" class="px-2 py-1 text-xs">GRADO (grade)</th>
                    <th scope="col" class="px-2 py-1 text-xs">FABRICACIÓN</th>
                    <th scope="col" class="px-2 py-1 text-xs">FECHA</th>
                    <th scope="col" class="px-2 py-1 text-xs">ACCIONES</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline dark:divide-outline-dark">
                @forelse ($orders as $order)
                    <tr class="even:bg-primary/5 dark:even:bg-primary-dark/10">
                        <td class="px-2 py-1 text-xs">
                            <span class="px-2 py-1 text-xs font-semibold rounded
                                {{ $this->getStatusBadgeClass($order->id) }}">
                                {{ $order->id }}
                            </span>
                        </td>
                        <td class="px-2 py-1 text-xs">
                            <span class="px-2 py-1 text-xs font-semibold rounded
                                {{ $this->getStatusBadgeClass($order->status) }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="px-2 py-1 text-xs">{{$order->wip}} </td>
                        <td class="px-2 py-1 text-xs">{{$order->pressure_min}} </td>
                        <td class="px-2 py-1 text-xs">{{$order->pressure_max}} </td>
                        <td class="px-2 py-1 text-xs">{{$order->design}} </td>
                        <td class="px-2 py-1 text-xs">{{$order->clase}} </td>
                        <td class="px-2 py-1 text-xs">
                            <span class="px-2 py-1 text-xs font-semibold rounded
                                {{ $this->getStatusBadgeClass($order->serial_number) }}">
                                {{ $order->serial_number }}
                            </span>
                        </td>
                        <td class="px-2 py-1 text-xs">{{$order->wheel_identifier}} </td>
                        <td class="px-2 py-1 text-xs">{{$order->tape_size}} </td>
                        <td class="px-2 py-1 text-xs">{{$order->wheel_distance}} </td>
                        <td class="px-2 py-1 text-xs">{{$order->axle_id}} </td>
                        <td class="px-2 py-1 text-xs">{{$order->size}} </td>
                        <td class="px-2 py-1 text-xs">{{$order->grade}} </td>
                        <td class="px-2 py-1 text-xs font-bold">{{$order->manufacture_date ? \Carbon\Carbon::parse($order->manufacture_date)->format('Y/m') : '—'}} </td>
                        <td class="px-2 py-1 text-xs">{{$order->created_at->format('d/m/Y')}} </td>
                        <td class="p-4 text-center">
                            <a href="{{ route('orders.show', $order) }}" wire:navigate
                                class="px-3 py-1 text-xs font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition">
                                Ver
                            </a>

                            <button
                                wire:click="edit({{ $order->id }})"
                                class="px-3 py-1 text-xs font-medium text-white bg-yellow-500 rounded-lg hover:bg-yellow-600 transition">
                                Editar
                            </button>

                            <button
                                wire:click="duplicate({{ $order->id }})"
                                class="px-3 py-1 text-xs font-medium text-white bg-purple-500 rounded-lg hover:bg-purple-600 transition">
                                Duplicar
                            </button>

                            @if($order->re_trabajo == 1)
                                <button
                                    wire:click="rework({{ $order->id }})"
                                    wire:confirm="¿Estás seguro de que deseas iniciar un retrabajo para esta orden?"
                                    class="px-3 py-1 text-xs font-medium text-white bg-blue-500 rounded-lg hover:bg-blue-600 transition">
                                    Retrabajo
                                </button>
                            @endif

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td class="colspan=5" class="p-4 text-center"> MANUFACTURER NOT FOUND</td>
                    </tr>
                @endforelse
                    
            </tbody>
        </table>
        <div class="px-2 py-1 text-xs">
            {{ $orders->links() }}
        </div>


    <!-- MODAL -->

@if($open)
<div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

    <div class="bg-surface-alt dark:bg-surface-dark-alt 
                w-full max-w-6xl rounded-lg shadow-lg 
                max-h-[90vh] overflow-y-auto">

        <!-- HEADER -->
        <div class="flex justify-between items-center p-4 border-b">
            <h2 class="text-lg font-semibold uppercase">
                {{ $isRework ? 'Nueva Orden de Retrabajo (Origen #' . $parentOrderId . ')' : ($isDuplicate ? 'Duplicar Orden' : 'Editar Orden #' . $order?->id) }}
            </h2>

            <button wire:click="close"
                class="text-gray-500 hover:text-red-500 text-xl">
                ✕
            </button>
        </div>

        <!-- FORM -->
        <form wire:submit="updateOrder" class="p-6">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                <!-- STATUS -->
                <div>
                    <label class="text-xs font-medium">
                        ESTADO (status)
                    </label>
                    <select wire:model="form.status"
                            class="border p-2 w-full rounded">
                        <option value=""></option>
                        <option value="PENDIENTE">PENDIENTE</option>
                        <option value="EN PROCESO">EN PROCESO</option>
                        <option value="CORRECTA">FINALIZA CORRECTA</option>
                        <option value="INCIDENTE">FINALIZA CON INCIDENCIA</option>
                    </select>
                    @error('form.status')
                        <span class="text-xs text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <!-- WIP SELECTION -->
                <div>
                    <label class="text-xs font-bold uppercase text-primary">
                        Seleccionar WIP
                    </label>
                    <select wire:model.live="form.wip_id"
                            class="border p-2 w-full rounded mt-1 bg-white dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-xs">
                        <option value="">-- Seleccionar WIP --</option>
                        @foreach($wips as $wip)
                            <option value="{{ $wip->id }}">{{ $wip->wip_code }} - {{ $wip->model }}</option>
                        @endforeach
                    </select>
                    @error('form.wip_id') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <!-- WHEEL SIDE -->
                <div>
                    <label class="text-xs font-bold uppercase text-primary">
                        Lado de Rueda
                    </label>
                    <select wire:model.live="form.wheel_side"
                            class="border p-2 w-full rounded mt-1 bg-white dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-xs text-center">
                        <option value="">-- Seleccionar Lado --</option>
                        <option value="right">Derecha (Right)</option>
                        <option value="left">Izquierda (Left)</option>
                    </select>
                    @error('form.wheel_side') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <!-- TIPO DE RUEDA (Auto-filled) -->
                <div>
                    <label class="text-xs font-bold uppercase text-gray-500">
                        Tipo de Rueda (Auto)
                    </label>
                    <input type="text" wire:model="form.wheel_type" readonly
                           class="border p-2 w-full rounded mt-1 bg-gray-100 dark:bg-gray-800 cursor-not-allowed text-xs" />
                </div>

                <x-form.input wire:model="form.pressure_min"
                              label="PRESIÓN MÍNIMA (min pressure)"
                              name="form.pressure_min" />

                <x-form.input wire:model="form.pressure_max"
                              label="PRESIÓN MÁXIMA (max pressure)"
                              name="form.pressure_max" />

                <x-form.input wire:model="form.manufacturer"
                              label="FABRICANTE (manufacturer)"
                              name="form.manufacturer" />

                <div>
                    <label class="text-xs font-bold uppercase">Año / Mes de Fabricación</label>
                    <div class="flex gap-2">
                        <select wire:model="manufacture_year" class="border p-2 w-full rounded text-xs">
                            <option value="">Año</option>
                            @for($y = date('Y'); $y >= 1990; $y--)
                                <option value="{{ $y }}">{{ $y }}</option>
                            @endfor
                        </select>
                        <select wire:model="manufacture_month" class="border p-2 w-full rounded text-xs">
                            <option value="">Mes</option>
                            @for($m = 1; $m <= 12; $m++)
                                <option value="{{ sprintf('%02d', $m) }}">{{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}</option>
                            @endfor
                        </select>
                    </div>
                    @error('form.manufacture_date') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
                </div>

                <x-form.input wire:model="form.design"
                              label="DISEÑO (design)"
                              name="form.design" />

                <x-form.input wire:model="form.clase"
                              label="CLASE (class)"
                              name="form.clase" />

                <x-form.input wire:model="form.serial_number"
                              label="NÚMERO SERIAL (SERIAL NUMBER)"
                              name="form.serial_number" />

                <!-- WHEEL IDENTIFIER -->
                <div>
                    <label class="text-xs font-medium">
                        IDENTIFICADOR DE RUEDA (WHEEL ID)
                    </label>
                    <select wire:model="form.wheel_identifier"
                            class="border p-2 w-full rounded">
                        <option value=""></option>
                        <option value="ID">ID</option>
                        <option value="NUM_SERIE">NUM SERIE</option>
                    </select>
                </div>

                <x-form.input wire:model="form.tape_size"
                              label="TAMAÑO DE LA CINTA TAPE/SIZE"
                              name="form.tape_size" />

                <x-form.input wire:model="form.wheel_distance"
                              label="DISTANCIA ENTRE RUEDAS (wheel distance)"
                              name="form.wheel_distance" />

                <x-form.input wire:model="form.axle_id"
                              label="IDENTIFICADOR DEL EJE (AXLE ID)"
                              name="form.axle_id" />

                <x-form.input wire:model="form.size"
                              label="TAMAÑO (size)"
                              name="form.size" />

                <x-form.input wire:model="form.grade"
                              label="GRADO (grade)"
                              name="form.grade" />

            </div>

            <!-- BOTÓN -->
            <div class="mt-8 flex justify-end">
                <button type="submit"
                    class="px-6 py-2 rounded bg-primary text-white font-medium hover:opacity-80 transition uppercase">
                    {{ $isRework ? 'Crear Retrabajo' : ($isDuplicate ? 'Crear Orden' : 'Actualizar') }}
                </button>
            </div>

        </form>

    </div>
</div>
@endif

</div>
