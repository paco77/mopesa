<div>
@if($open)
<div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50">

    <div class="bg-surface-alt dark:bg-surface-dark-alt 
                w-full max-w-6xl rounded-lg shadow-lg 
                max-h-[90vh] overflow-y-auto">

        <!-- HEADER -->
        <div class="flex justify-between items-center p-4 border-b">
            <h2 class="text-lg font-semibold">
                EDITAR ORDEN #{{ $order?->id }}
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
                    @error('form.status')
                        <span class="text-sm text-red-600">{{ $message }}</span>
                    @enderror
                </div>

                <!-- WHEEL TYPE -->
                <div>
                    <label class="text-sm font-medium">
                        TIPO DE RUEDA (wheel type)
                    </label>
                    <select wire:model="form.wheel_type"
                            class="border p-2 w-full rounded">
                        <option value=""></option>
                        @foreach($wheels as $wheel)
                            <option value="{{ $wheel->name }}">{{ $wheel->name }}</option>
                        @endforeach
                    </select>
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

                <x-form.input wire:model="form.manufacture_date"
                              label="FECHA DE FABRICACIÓN"
                              name="form.manufacture_date"
                              type="date" />

                <x-form.input wire:model="form.design"
                              label="DISEÑO (design)"
                              name="form.design" />

                <x-form.input wire:model="form.clase"
                              label="CLASE (class)"
                              name="form.clase" />

                <x-form.input wire:model="form.serial_number"
                              label="NÚMERO SERIAL"
                              name="form.serial_number" />

                <!-- WHEEL IDENTIFIER -->
                <div>
                    <label class="text-sm font-medium">
                        IDENTIFICADOR DE RUEDA
                    </label>
                    <select wire:model="form.wheel_identifier"
                            class="border p-2 w-full rounded">
                        <option value=""></option>
                        <option value="ID">ID</option>
                        <option value="NUM_SERIE">NUM SERIE</option>
                    </select>
                </div>

                <x-form.input wire:model="form.tape_size"
                              label="TAMAÑO DE LA CINTA"
                              name="form.tape_size" />

                <x-form.input wire:model="form.wheel_distance"
                              label="DISTANCIA ENTRE RUEDAS"
                              name="form.wheel_distance" />

                <x-form.input wire:model="form.axle_id"
                              label="IDENTIFICADOR DEL EJE"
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
                    class="px-6 py-2 rounded bg-primary text-white font-medium hover:opacity-80 transition">
                    ACTUALIZAR
                </button>
            </div>

        </form>

    </div>
</div>
@endif
</div>