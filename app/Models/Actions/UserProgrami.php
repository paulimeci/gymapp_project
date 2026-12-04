<?php

namespace App\Models\Actions;

use App\Models\Structure\ProgrametEStervitjes;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProgrami extends Model
{
    protected $table = 'act_user_programi';
    protected $guarded = [];

    public function programVariant(): BelongsTo
    {
        return $this->belongsTo(ProgramVariant::class, 'program_variant_id');
    }

    public function program(): BelongsTo
    {
        // Lidhet me tabelën tënde ekzistuese të programeve
        return $this->belongsTo(ProgramVariant::class, 'program_id');
    }
}
