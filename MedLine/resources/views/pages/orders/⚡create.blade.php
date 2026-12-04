<?php

use App\Models\Doctor;
use App\Models\Order;
use App\Models\Status;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Title('Запись к врачу')] class extends Component {
    public string $specialization = '';
    public string $doctor = '';
    public string $date = '';
    public string $time = '';
    public string $reason = '';
    public string $payment = '';

    public function updatedSpecialization(): void
    {
        $this->doctor = '';
    }

    public function updatedDate(): void
    {
        $this->resetValidation('doctor');
    }

    public function updatedTime(): void
    {
        $this->resetValidation('doctor');
    }

    protected function rules(): array
    {
        return [
            'specialization' => ['required', Rule::in(Order::SPECIALIZATIONS)],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => [
                'required',
                'date_format:H:i',
                'after_or_equal:09:00',
                'before_or_equal:18:00',
                function ($attribute, $value, $fail) {
                    $minutes = (int) substr($value, 3, 2);
                    if (! in_array($minutes, [0, 30], true)) {
                        $fail('Время должно быть кратно 30 минутам.');
                    }
                },
            ],
            'doctor' => [
                'required',
                Rule::exists('doctors', 'fullname')->where('specialization', $this->specialization),
                Rule::unique('orders')->where(fn ($query) => $query
                    ->where('date', $this->date)
                    ->where('time', $this->time)),
            ],
            'reason' => ['required', 'string', 'max:1000'],
            'payment' => ['required', Rule::in(Order::PAYMENTS)],
        ];
    }

    public function with(): array
    {
        return [
            'doctors' => Doctor::where('specialization', $this->specialization)
                ->orderBy('fullname')
                ->get(),
        ];
    }

    public function save(): void
    {
        $data = $this->validate();
        $data['status_id'] = Status::where('title', Status::NEW)->value('id');

        auth()->user()->orders()->create($data);

        session()->flash('success', 'Вы записаны на приём. Статус записи — «новая».');
        $this->redirectRoute('orders.index', navigate: true);
    }
}; ?>

<section class="mx-auto w-full max-w-2xl">
    <flux:heading size="xl" level="1">Запись к врачу</flux:heading>
    <flux:subheading class="mb-6">Заполните форму — менеджер клиники подтвердит запись.</flux:subheading>

    <form wire:submit="save" class="grid gap-6 sm:grid-cols-2">
        <flux:select wire:model.live="specialization" label="Специализация" required>
            <flux:select.option value="">Выберите специализацию</flux:select.option>
            @foreach (\App\Models\Order::SPECIALIZATIONS as $item)
                <flux:select.option :value="$item">{{ $item }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:select wire:model="doctor" label="Врач" required>
            <flux:select.option value="">Выберите врача</flux:select.option>
            @foreach ($doctors as $doctor)
                <flux:select.option :value="$doctor->fullname">{{ $doctor->fullname }}</flux:select.option>
            @endforeach
        </flux:select>

        <flux:input wire:model="date" type="date" label="Дата приёма" :min="now()->toDateString()" required />

        <div>
            <flux:input
                wire:model="time"
                type="time"
                label="Время приёма"
                min="09:00"
                max="18:00"
                step="1800"
                required
            />
            <flux:text class="mt-1 text-sm text-zinc-500">
                Клиника работает с 09:00 до 18:00, приём каждые 30 минут.
            </flux:text>
        </div>

        <flux:textarea wire:model="reason" label="Причина обращения" rows="3" class="sm:col-span-2" required
            placeholder="Кратко опишите жалобы" />

        <flux:radio.group wire:model="payment" label="Способ оплаты" class="sm:col-span-2">
            @foreach (\App\Models\Order::PAYMENTS as $item)
                <flux:radio :value="$item" :label="$item" />
            @endforeach
        </flux:radio.group>

        <div class="flex flex-col-reverse gap-3 sm:col-span-2 sm:flex-row sm:justify-end">
            <flux:button :href="route('orders.index')" wire:navigate>Отмена</flux:button>
            <flux:button type="submit" variant="primary">Записаться</flux:button>
        </div>
    </form>
</section>