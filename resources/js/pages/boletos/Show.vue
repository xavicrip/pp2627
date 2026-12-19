<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Badge } from '@/components/ui/badge';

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
            { title: 'Detalle del boleto', href: '/boletos/show' },
        ],
    },
});
</script>

<template>
    <Head :title="`Boleto ${boleto.codigo}`" />

    <div class="mx-auto flex w-full max-w-2xl flex-col gap-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold">
                    Boleto {{ boleto.codigo }}
                </h1>
                <p class="text-sm text-muted-foreground">Detalle del boleto.</p>
            </div>
            <Badge variant="secondary">{{ boleto.estado }}</Badge>
        </div>

        <div class="grid gap-4 rounded-xl border p-6 sm:grid-cols-2">
            <div>
                <p class="text-sm text-muted-foreground">Pasajero</p>
                <p class="font-medium">{{ boleto.pasajero }}</p>
            </div>
            <div>
                <p class="text-sm text-muted-foreground">Precio</p>
                <p class="font-medium">${{ boleto.precio }}</p>
            </div>
            <div>
                <p class="text-sm text-muted-foreground">Origen</p>
                <p class="font-medium">{{ boleto.origen }}</p>
            </div>
            <div>
                <p class="text-sm text-muted-foreground">Destino</p>
                <p class="font-medium">{{ boleto.destino }}</p>
            </div>
            <div>
                <p class="text-sm text-muted-foreground">Fecha de viaje</p>
                <p class="font-medium">{{ boleto.fecha_viaje }}</p>
            </div>
        </div>

        <div class="flex justify-end gap-3">
            <Button variant="outline" as-child>
                <Link href="/boletos">Volver</Link>
            </Button>
            <Button as-child>
                <Link :href="`/boletos/${boleto.id}/edit`">Editar</Link>
            </Button>
        </div>
    </div>
</template>
