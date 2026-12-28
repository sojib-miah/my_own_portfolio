<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\DatabaseNotification;

class Contact extends Model
{
    protected $guarded = [];

    protected $casts = ['read_at' => 'datetime'];

    /** Read or unread for every admin, in the list and on the bell. */
    public function markRead(bool $read = true): void
    {
        $this->update(['read_at' => $read ? $this->read_at ?? now() : null]);
        DatabaseNotification::where('data->contact_id', $this->id)->update(['read_at' => $this->read_at]);
    }
}
