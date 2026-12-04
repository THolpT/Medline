<?php

use App\Models\Status;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Мои записи')] class extends Component {
    public function with(): array
    {
        return [
            'orders' => auth()->user()->orders()->with('status')->latest()->get(),
        ];
    }

    public function cancel(int $orderId): void
    {
        $order = auth()->user()->orders()->with('status')->findOrFail($orderId);

        if ($order->status->title !== Status::NEW) {
            abort(403, 'Отменить можно только новую запись.');
        }

        $order->update([
            'status_id' => Status::where('title', 'отменена')->value('id'),
        ]);

        session()->flash('success', 'Запись отменена.');
    }
}; ?>

<section class="mx-auto w-full max-w-4xl">
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <flux:heading size="xl" level="1">Мои записи</flux:heading>
        <flux:button variant="primary" icon="plus" :href="route('orders.create')" wire:navigate>Записаться к врачу</flux:button>
    </div>

    @if (session('success'))
        <flux:callout variant="success" icon="check-circle" class="mb-6" :heading="session('success')" />
    @endif

    <div class="grid gap-4">
        @forelse ($orders as $order)
            <x-order-card :order="$order" wire:key="order-{{ $order->id }}">
                @if ($order->status->title === \App\Models\Status::NEW)
                    <x-slot:actions>
                        <flux:button
                            size="sm"
                            variant="danger"
                            wire:click="cancel({{ $order->id }})"
                            wire:confirm="Отменить запись?"
                        >
                            Отменить
                        </flux:button>
                    </x-slot:actions>
                @endif
            </x-order-card>
        @empty
            <flux:text>У вас пока нет записей на приём.</flux:text>
        @endforelse
    </div>
</section>