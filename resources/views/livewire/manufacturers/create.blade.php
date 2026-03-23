<div>
    <form wire:submit="store" wire:submit.prevent="store" class="space-y-4 max-w-2xl p-4 bg-surface-alt dark:bg-surface-dark-alt rounded-lg shadow-md">
        <div class="flex w-full max-w-xs flex-col gap-1 text-on-surface dark:text-on-surface-dark">
            <x-form.input wire:model='form.code' label='CODE (codigo)' name="form.code" placeholder="Enter manufacturer code" />
            <x-form.input wire:model='form.name' label='NAME (nombre)' name="form.name" placeholder="Enter manufacturer name" />
            <x-form.input wire:model='form.country' label='COUNTRY (pais)' name="form.country" placeholder="Enter country" />
            <label class="text-sm font-medium text-on-surface dark:text-on-surface-dark">
                TYPE (tipo)
            </label>
            <select wire:model="form.type" name="form.type" class="border p-2 w-full" >
                <option value="">Select TYPE</option>
                <option value="RUEDAS">RUEDAS</option>
                <option value="EJES">EJES</option>
                <option value="AMBOS">AMBOS</option>
            </select>
            <!--x-form.input wire:model='form.type' label='TYPE (tipo)' name="form.type" placeholder="Enter type" /-->
            <label class="text-sm font-medium text-on-surface dark:text-on-surface-dark">
                STATE (estado)
            </label>
            <select wire:model="form.state" name="form.state" class="border p-2 w-full" >
                <option value="">Select STATE</option>
                <option value="HOMOLOGADO">HOMOLOGADO</option>
                <option value="ACTIVE">ACTIVE</option>
                <option value="INACTIVE">INACTIVE</option>
            </select>
            <!--x-form.input wire:model='form.state' label='STATE (estado)' name="form.state" placeholder="Enter state" /-->
            <x-form.input wire:model='form.contact' label='CONTACT (contacto)' name="form.contact" placeholder="Enter contact" />
            <x-form.input wire:model='form.email' label='EMAIL (correo)' name="form.email" placeholder="Enter email" />
            <x-form.input wire:model='form.phone' label='PHONE (teléfono)' name="form.phone" placeholder="Enter phone" />
            <x-form.input wire:model='form.norms' label='NORMS (normas)' name="form.norms" placeholder="Enter norms" />
            <x-form.input wire:model='form.certifications' label='CERTIFICATION (certifcacion)' name="form.certifications" placeholder="Enter certification" />
        </div>
        <button type="submit" class="whitespace-nowrap rounded-radius bg-primary border border-primary px-4 py-2 text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 text-center focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:opacity-75 disabled:cursor-not-allowed dark:bg-primary-dark dark:border-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark">SAVE</button>

    </form>
</div>
