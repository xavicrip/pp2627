<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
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

defineProps<{
    boletos: {
        data: Boleto[];
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
}>();

defineOptions({
    layout: {
        breadcrumbs: [{ title: 'Boletos', href: '/boletos' }],
    },
});

function eliminar(boleto: Boleto): void {
    if (window.confirm(`Eliminar el boleto ${boleto.codigo}?`)) {
        router.delete(`/boletos/${boleto.id}`);
    }
}
</script>

<template>
    <Head title="Boletos" />

    <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-semibold">Boletos</h1>
                <p class="text-sm text-muted-foreground">
                    Gestiona los boletos emitidos.
                </p>
            </div>
            <Button as-child>
                <Link href="/boletos/create">Nuevo boleto</Link>
            </Button>
        </div>

        <div class="overflow-x-auto rounded-xl border">
            <table class="w-full text-sm">
                <thead class="border-b bg-muted/40">
                    <tr class="text-left">
                        <th class="px-4 py-3">Codigo</th>
                        <th class="px-4 py-3">Pasajero</th>
                        <th class="px-4 py-3">Ruta</th>
                        <th class="px-4 py-3">Viaje</th>
                        <th class="px-4 py-3">Precio</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <tr
                        v-for="boleto in boletos.data"
                        :key="boleto.id"
                        class="border-b last:border-0"
                    >
                        <td class="px-4 py-3 font-medium">
                            {{ boleto.codigo }}
                        </td>
                        <td class="px-4 py-3">{{ boleto.pasajero }}</td>
                        <td class="px-4 py-3">
                            {{ boleto.origen }} - {{ boleto.destino }}
                        </td>
                        <td class="px-4 py-3">{{ boleto.fecha_viaje }}</td>
                        <td class="px-4 py-3">${{ boleto.precio }}</td>
                        <td class="px-4 py-3">
                            <Badge variant="secondary">{{
                                boleto.estado
                            }}</Badge>
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <Button variant="outline" size="sm" as-child>
                                    <Link :href="`/boletos/${boleto.id}`"
                                        >Ver</Link
                                    >
                                </Button>
                                <Button variant="outline" size="sm" as-child>
                                    <Link :href="`/boletos/${boleto.id}/edit`"
                                        >Editar</Link
                                    >
                                </Button>
                                <Button
                                    variant="destructive"
                                    size="sm"
                                    @click="eliminar(boleto)"
                                    >Eliminar</Button
                                >
                            </div>
                        </td>
                    </tr>
                    <tr v-if="boletos.data.length === 0">
                        <td
                            colspan="7"
                            class="px-4 py-10 text-center text-muted-foreground"
                        >
                            No hay boletos registrados.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <nav v-if="boletos.links.length > 3" class="flex flex-wrap gap-2">
            <Button
                v-for="link in boletos.links"
                :key="link.label"
                variant="outline"
                size="sm"
                :disabled="!link.url"
                as-child
            >
                <Link v-if="link.url" :href="link.url" v-html="link.label" />
            </Button>
        </nav>
    </div>
</template>
