<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'parent_ticket_id',
        'title',
        'description',
        'status',
        'priority',
        'area',
        'user_id',
        'assigned_to',
    ];

    protected static function booted()
    {
        static::creating(function ($model) {
            if (empty($model->{$model->getKeyName()})) {
                $model->{$model->getKeyName()} = (string) Str::uuid();
            }
        });
    }

    public function parent()
    {
        return $this->belongsTo(Ticket::class, 'parent_ticket_id');
    }

    public function subtickets()
    {
        return $this->hasMany(Ticket::class, 'parent_ticket_id');
    }

    public function messages()
    {
        return $this->hasMany(TicketMessage::class);
    }

    public function logs()
    {
        return $this->hasMany(TicketLog::class);
    }
}