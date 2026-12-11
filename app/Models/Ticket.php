<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $fillable = [
        'ticket_number',
        'user_id',
        'instance_name',
        'assigned_to',
        'category_id',
        'title',
        'description',
        'status',
        'assigned_at',
        'completed_at',
    ];

    public const STATUS_IN_PROGRESS = 'Dalam Proses';
    public const STATUS_COMPLETED = 'Selesai';
    public const STATUS_REJECTED = 'Ditolak';

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignedOfficer(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'assigned_to'
        );
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function attachments(): HasMany
    {
        return $this->hasMany(Attachment::class);
    }

}
