<div>
    <form wire:submit="storeOrder"
          class="p-6 bg-surface-alt dark:bg-surface-dark-alt rounded-lg shadow-md">

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

            <!-- STATE -->
            <div>
                <label class="text-sm font-medium">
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
            </div>

            <!-- WIP SELECTION -->
            <div>
                <label class="text-sm font-medium uppercase text-primary">
                    Seleccionar WIP
                </label>
                <select wire:model.live="form.wip_id"
                        class="border p-2 w-full rounded mt-1 bg-white dark:bg-gray-900 border-gray-300 dark:border-gray-700">
                    <option value="">-- Seleccionar WIP --</option>
                    @foreach($wips as $wip)
                        <option value="{{ $wip->id }}">{{ $wip->wip_code }} - {{ $wip->model }}</option>
                    @endforeach
                </select>
                @error('form.wip_id') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </div>

            <!-- WHEEL SIDE -->
            <div>
                <label class="text-sm font-medium uppercase text-primary">
                    Lado de Rueda
                </label>
                <select wire:model.live="form.wheel_side"
                        class="border p-2 w-full rounded mt-1 bg-white dark:bg-gray-900 border-gray-300 dark:border-gray-700">
                    <option value="">-- Seleccionar Lado --</option>
                    <option value="right">Derecha (Right)</option>
                    <option value="left">Izquierda (Left)</option>
                </select>
                @error('form.wheel_side') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </div>

            <!-- TIPO DE RUEDA (Auto-filled) -->
            <div>
                <label class="text-sm font-medium uppercase text-gray-500">
                    Tipo de Rueda (Auto)
                </label>
                <input type="text" wire:model="form.wheel_type" readonly
                       class="border p-2 w-full rounded mt-1 bg-gray-100 dark:bg-gray-800 cursor-not-allowed" />
            </div>

            <x-form.input wire:model="form.pressure_min"
                          label="PRESIÓN MÍNIMA(min pressure)"
                          name="form.pressure_min" />

            <x-form.input wire:model="form.pressure_max"
                          label="PRESIÓN MÁXIMA (max pressure)"
                          name="form.pressure_max" />

            <x-form.input wire:model="form.manufacturer"
                          label="FABRICANTE (manufacturer)"
                          name="form.manufacturer" />

            <x-form.input wire:model="form.manufacture_date"
                          label="FECHA DE FABRICACIÓN (manufacturer date)"
                          name="form.manufacture_date" type="date" />

            <x-form.input wire:model="form.design"
                          label="DISEÑO (design)"
                          name="form.design" />

            <x-form.input wire:model="form.clase"
                          label="CLASE (class)"
                          name="form.clase" />

            <x-form.input wire:model="form.serial_number"
                          label="NÚMERO SERIAL (serial number)"
                          name="form.serial_number" />

            <!-- WHEEL IDENTIFIER -->
            <div>
                <label class="text-sm font-medium">
                    IDENTIFICADOR DE RUEDA (wheel id)
                </label>
                <select wire:model="form.wheel_identifier"
                        class="border p-2 w-full rounded">
                    <option value=""></option>
                    <option value="ID">ID</option>
                    <option value="NUM_SERIE">NUM SERIE</option>
                </select>
            </div>

            <x-form.input wire:model="form.tape_size"
                          label="TAMAÑO DE LA CINTA (tape/size)"
                          name="form.tape_size" />

            <x-form.input wire:model="form.wheel_distance"
                          label="DISTANCIA ENTRE RUEDAS (wheel distance)"
                          name="form.wheel_distance" />

            <x-form.input wire:model="form.axle_id"
                          label="IDENTIFICADOR DEL EJE (axle id)"
                          name="form.axle_id" />

            <x-form.input wire:model="form.size"
                          label="TAMAÑO (size)"
                          name="form.size" />

            <x-form.input wire:model="form.grade"
                          label="GRADO (grade)"
                          name="form.grade" />

        </div>

        <!-- Botón centrado y ancho completo -->
        <div class="mt-8">
            <button type="submit"
                    class="w-full md:w-auto px-6 py-2 rounded bg-primary text-white font-medium hover:opacity-80 transition">
                GUARDAR
            </button>
        </div>

    </form>
</div>
