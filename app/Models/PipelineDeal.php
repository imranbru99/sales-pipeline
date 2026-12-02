<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PipelineDeal extends Model
{
    protected $table = 'pipeline_deals';

    protected $fillable = ['deal', 'stage', 'amount', 'blocker'];

    protected $casts = ['amount' => 'decimal:2'];
}
