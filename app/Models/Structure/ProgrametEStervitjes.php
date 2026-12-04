<?php

namespace App\Models\Structure;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class ProgrametEStervitjes extends Model
{
    protected $table='excs_programet_e_stervitjes';
    protected $guarded = [];


    public function kategorite(): BelongsToMany
    {
        return $this->belongsToMany(
            Kategorite::class,
            'excs_program_kategoria',
            'program_id',
            'kategoria_id'
        )->withPivot('radha')->withTimestamps();
    }


}
