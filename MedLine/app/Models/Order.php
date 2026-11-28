<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $guarded = [];

    public const SPECIALIZATIONS = ['Терапевт', 'Стоматолог', 'Дерматолог', 'Невролог'];

    public const DOCTORS = [
        'Смирнова Анна Сергеевна',
        'Кузнецов Дмитрий Олегович',
        'Попова Елена Викторовна',
        'Соколов Михаил Андреевич',
    ];

    public const PAYMENTS = ['Наличные', 'Банковская карта', 'Безналичный расчёт (онлайн)'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }
    
    public function status()
    {
        return $this->belongsTo(Status::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
