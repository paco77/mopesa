<div class="flex h-full w-full flex-1 flex-col gap-4 rounded-xl">

    {{-- HEADER --}}
    <div class="flex items-center justify-between">
        <h1 class="text-xl font-bold uppercase">
            Detalle de Orden #{{ $order->id }}
        </h1>

        <a href="{{ route('wips.index') }}" wire:navigate
            class="px-4 py-2 rounded bg-gray-500 text-white text-xs font-medium hover:opacity-80 transition uppercase">
            ← Volver
        </a>
    </div>

    {{-- ESTADO BADGE --}}
    <div>
        <span class="px-3 py-1 text-sm font-semibold rounded
            @switch($order->status)
                @case('PENDIENTE') bg-yellow-100 text-yellow-800 @break
                @case('EN PROCESO') bg-blue-100 text-blue-800 @break
                @case('FINALIZA CORRECTA') bg-green-100 text-green-800 @break
                @case('FINALIZA CON INCIDENCIA') bg-red-100 text-red-800 @break
                @default bg-gray-100 text-gray-800
            @endswitch
        ">
            {{ $order->status }}
        </span>
    </div>

    {{-- DETALLES --}}
    <div class="bg-surface-alt dark:bg-surface-dark-alt rounded-lg shadow p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-7">

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Tipo de Rueda</span>
                <p class="text-sm mt-1">{{ $order->wheel_type ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Presión Mínima</span>
                <p class="text-sm mt-1">{{ $order->pressure_min ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Presión Máxima</span>
                <p class="text-sm mt-1">{{ $order->pressure_max ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Presión Mín. Real</span>
                <p class="text-sm mt-1">{{ $order->pressure_min_real ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Presión Máx. Real</span>
                <p class="text-sm mt-1">{{ $order->pressure_max_real ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Fabricante</span>
                <p class="text-sm mt-1">{{ $order->manufacturer ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Fecha de Fabricación</span>
                <p class="text-sm mt-1">{{ $order->manufacture_date ? \Carbon\Carbon::parse($order->manufacture_date)->format('Y/m') : '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Diseño</span>
                <p class="text-sm mt-1">{{ $order->design ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Clase</span>
                <p class="text-sm mt-1">{{ $order->clase ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Número Serial</span>
                <p class="text-sm mt-1">{{ $order->serial_number ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Identificador de Rueda</span>
                <p class="text-sm mt-1">{{ $order->wheel_identifier ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Tamaño de Cinta</span>
                <p class="text-sm mt-1">{{ $order->tape_size ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Distancia entre Ruedas</span>
                <p class="text-sm mt-1">{{ $order->wheel_distance ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Identificador del Eje</span>
                <p class="text-sm mt-1">{{ $order->axle_id ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Tamaño</span>
                <p class="text-sm mt-1">{{ $order->size ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Grado</span>
                <p class="text-sm mt-1">{{ $order->grade ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Operador</span>
                <p class="text-sm mt-1">{{ $order->operador ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Turno</span>
                <p class="text-sm mt-1">{{ $order->turno ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Tiempo</span>
                <p class="text-sm mt-1">{{ $order->tiempo ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Comentario</span>
                <p class="text-sm mt-1">{{ $order->comentario ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Retrabajo</span>
                <p class="text-sm mt-1">{{ $order->re_trabajo ? 'Sí' : 'No' }}</p>
            </div>

            @if($order->parent_order_id)
            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Orden Origen</span>
                <p class="text-sm mt-1">#{{ $order->parent_order_id }}</p>
            </div>
            @endif

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">WIP</span>
                <p class="text-sm mt-1 font-semibold">{{ $order->wip ?? '—' }}</p>
            </div>

            @if($guessedSide)
            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Lado Rueda (WIP)</span>
                <p class="text-sm mt-1 uppercase font-bold text-blue-600">
                    {{ $guessedSide === 'right' ? 'DERECHA (RIGHT)' : 'IZQUIERDA (LEFT)' }}
                    @if(!$order->wheel_side)
                        <span class="text-[10px] font-normal text-gray-400 normal-case">(Detectado automáticamente)</span>
                    @endif
                </p>
            </div>
            @endif

            @if($wipWheel)
            <div class="col-span-full mt-6 bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg border border-blue-100 dark:border-blue-800">
                <div class="flex items-center gap-2 mb-4">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <h3 class="text-sm font-bold uppercase text-blue-800 dark:text-blue-300">
                        Especificaciones Técnicas Originales del WIP ({{ $guessedSide === 'right' ? 'Derecha' : 'Izquierda' }})
                    </h3>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6">
                    <div>
                        <span class="block text-[10px] font-bold text-blue-600/70 uppercase">Código Rueda</span>
                        <p class="text-sm mt-1 font-mono font-bold">{{ $wipWheel['code'] ?? '—' }}</p>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-blue-600/70 uppercase">Diámetro</span>
                        <p class="text-sm mt-1">{{ $wipWheel['diametro_nom'] ?? '—' }}</p>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-blue-600/70 uppercase">Ancho</span>
                        <p class="text-sm mt-1">{{ $wipWheel['ancho'] ?? '—' }}</p>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-blue-600/70 uppercase">Perfil</span>
                        <p class="text-sm mt-1">{{ $wipWheel['profile'] ?? '—' }}</p>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-blue-600/70 uppercase">Material</span>
                        <p class="text-sm mt-1">{{ $wipWheel['material'] ?? '—' }}</p>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold text-blue-600/70 uppercase">Tipo</span>
                        <p class="text-sm mt-1">{{ $wipWheel['wheel_type'] ?? '—' }}</p>
                    </div>
                </div>
            </div>
            @endif

            <div class="mt-2">
                <span class="block text-xs font-medium text-gray-500 uppercase">Fecha de Creación</span>
                <p class="text-sm mt-1">{{ $order->created_at?->format('d/m/Y H:i') ?? '—' }}</p>
            </div>

            <div>
                <span class="block text-xs font-medium text-gray-500 uppercase">Última Actualización</span>
                <p class="text-sm mt-1">{{ $order->updated_at?->format('d/m/Y H:i') ?? '—' }}</p>
            </div>

        </div>
    </div>

    {{-- SECCIÓN DE GRÁFICAS --}}
    <div class="bg-surface-alt dark:bg-surface-dark-alt rounded-lg shadow p-6">
        <h2 class="text-lg font-semibold uppercase mb-4 text-center">Gráfica</h2>

        <div class="flex justify-center">

            {{-- Gráfica  --}}
            <div class="border border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-12 flex items-center justify-center min-h-[600px] w-full max-w-4xl">
                <p class="text-sm text-gray-400 uppercase">Gráfica 1</p>
            </div>
        </div>
    </div>

</div>
