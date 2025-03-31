<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionLog extends Model
{
    protected $table = 'transaction_log';

    protected $guarded = [];

    protected $casts = [
        'request_json' => 'json',
        'response_json' => 'json',
    ];
}
