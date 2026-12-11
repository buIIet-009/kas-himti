<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MonthlySetting extends Model
{
    protected $fillable = ['month', 'year', 'amount', 'due_date', 'created_by'];

    public function bills(): HasMany
    {
        return $this->hasMany(Bill::class);
    }

    public function getPeriodLabelAttribute(): string
    {
        return \Carbon\Carbon::createFromDate($this->year, $this->month, 1)->translatedFormat('F Y');
    }
}
