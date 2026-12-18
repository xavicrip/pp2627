<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { dashboard } from '@/routes';

defineOptions({
    layout: {
        breadcrumbs: [
            {
                title: 'Dashboard',
                href: dashboard(),
            },
        ],
    },
});
</script>

<template>
    <Head title="Dashboard" />

    <div class="flex flex-1 flex-col gap-6 p-4">
        <div class="rounded-xl border p-6">
            <h1 class="text-2xl font-semibold">Administracion de boletos</h1>
            <p class="mt-2 text-sm text-muted-foreground">
                Consulta, crea y administra los boletos de viaje.
            </p>
            <Button class="mt-5" as-child>
                <Link href="/boletos">Ir a boletos</Link>
            </Button>
        </div>
    </div>
</template>
