<x-layouts::auth>
    <div class="mx-auto max-w-md text-center">
        <flux:heading size="xl" level="1">403 — Доступ запрещён</flux:heading>
        <flux:text class="mt-4">
            У вас нет прав для просмотра этой страницы.
        </flux:text>
        <flux:button :href="url('/')" variant="primary" class="mt-6">
            На главную
        </flux:button>
    </div>
</x-layouts::auth>