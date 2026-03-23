<div>
    <form wire:submit="storeWheel"  class="space-y-4 max-w-2xl p-4 bg-surface-alt dark:bg-surface-dark-alt rounded-lg shadow-md">
        <div class="flex w-full max-w-xs flex-col gap-1 text-on-surface dark:text-on-surface-dark">
            <label class="text-sm font-medium text-on-surface dark:text-on-surface-dark">
                SELECTOR TYPE (tipo de selector)
            </label>
            <select wire:model="form.selector" name="form.selector" class="border p-2 w-full" >
                <option value="">Select SELECTOR</option>
                <option value="RUEDA ">R</option>
                <option value="RUEDA L">L</option>
                <option value="ESPECIAL">SPECIAL</option>
            </select>
            <x-form.input wire:model='form.name' label='NAME (nombre)' name="form.name" placeholder="Enter name" />
            <label class="text-sm font-medium text-on-surface dark:text-on-surface-dark">
                wheel type (tipo de rueda)
            </label>
            <select wire:model="form.wheel_type" name="form.wheel_type" class="border p-2 w-full" >
                <option value="">Select type</option>
                <option value="ESTANDAR">STANDAR</option>
                <option value="ESPECIAL">SPECIAL</option>
            </select>
            <x-form.input wire:model='form.diametro_nom' label='diametro_nom (diametro nominal)' name="form.diametro_nom" placeholder="Enter diametro nominal" />
            
            <x-form.input wire:model='form.ancho' label='WIDTH (ancho)' name="form.ancho" placeholder="Enter width" />
            <x-form.input wire:model='form.profile' label='PROFILE (PERFIL)' name="form.profile" placeholder="Enter profile" />
            <x-form.input wire:model='form.material' label='MATERIAL' name="form.material" placeholder="Enter material" />
        </div>
        <button type="submit" 
                class="whitespace-nowrap rounded-radius bg-primary border border-primary px-4 py-2 text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed dark:bg-primary-dark dark:border-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark">
                SAVE</button>
    </form>
</div>
