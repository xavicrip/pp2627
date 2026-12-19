<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

type Boleto = {
    id: number;
    codigo: string;
    pasajero: string;
    origen: string;
    destino: string;
    fecha_viaje: string;
    precio: string;
    estado: string;
};

const props = defineProps<{ boleto: Boleto }>();

defineOptions({
    layout: {
        breadcrumbs: [
            { title: 'Boletos', href: '/boletos' },
            { title: 'Editar boleto', href: '/boletos/edit' },
        ],
    },
});

const form = useForm({
    codigo: props.boleto.codigo,
    pasajero: props.boleto.pasajero,
    origen: props.boleto.origen,
    destino: props.boleto.destino,
    fecha_viaje: props.boleto.fecha_viaje,
    precio: props.boleto.precio,
    estado: props.boleto.estado,
});

function submit(): void {
    form.put(`/boletos/${props.boleto.id}`);
}
</script>

<template>
    <Head title="Editar boleto" />

    <div class="mx-auto flex w-full max-w-3xl flex-col gap-6">
        <div>
            <h1 class="text-2xl font-semibold">Editar boleto</h1>
            <p class="text-sm text-muted-foreground">
                Actualiza la informacion del boleto.
            </p>
        </div>

        <form class="grid gap-5 rounded-xl border p-6" @submit.prevent="submit">
            <div class="grid gap-2">
                <Label for="codigo">Codigo</Label>
                <Input id="codigo" v-model="form.codigo" required />
                <InputError :message="form.errors.codigo" />
            </div>

            <div class="grid gap-2">
                <Label for="pasajero">Pasajero</Label>
                <Input id="pasajero" v-model="form.pasajero" required />
                <InputError :message="form.errors.pasajero" />
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="origen">Origen</Label>
                    <Input id="origen" v-model="form.origen" required />
                    <InputError :message="form.errors.origen" />
                </div>
                <div class="grid gap-2">
                    <Label for="destino">Destino</Label>
                    <Input id="destino" v-model="form.destino" required />
                    <InputError :message="form.errors.destino" />
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2">
                <div class="grid gap-2">
                    <Label for="fecha_viaje">Fecha de viaje</Label>
                    <Input
                        id="fecha_viaje"
                        type="date"
                        v-model="form.fecha_viaje"
                        required
                    />
                    <InputError :message="form.errors.fecha_viaje" />
                </div>
                <div class="grid gap-2">
                    <Label for="precio">Precio</Label>
                    <Input
                        id="precio"
                        type="number"
                        min="0"
                        step="0.01"
                        v-model="form.precio"
                        required
                    />
                    <InputError :message="form.errors.precio" />
                </div>
            </div>

            <div class="grid gap-2">
                <Label for="estado">Estado</Label>
                <select
                    id="estado"
                    v-model="form.estado"
                    class="h-9 rounded-md border bg-background px-3 text-sm"
                >
                    <option value="emitido">Emitido</option>
                    <option value="usado">Usado</option>
                    <option value="cancelado">Cancelado</option>
                </select>
                <InputError :message="form.errors.estado" />
            </div>

            <div class="flex justify-end gap-3">
                <Button type="button" variant="outline" as-child>
                    <a href="/boletos">Cancelar</a>
                </Button>
                <Button type="submit" :disabled="form.processing"
                    >Guardar cambios</Button
                >
            </div>
        </form>
    </div>
</template>
