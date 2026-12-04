<?php

namespace App\Models\Structure;

use App\Models\Structure\ProgrametEStervitjes; // kontrollo emrin e saktë të modelit të programeve
use App\Models\Structure\Ushtrimet;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Kategorite extends Model
{
    protected $table = 'excs_kategorite';
    protected $guarded = [];

    public function ushtrimet(): BelongsToMany
    {
        return $this->belongsToMany(
            Ushtrimet::class,
            'excs_kategoria_ushtrimet',
            'kategoria_id',
            'ushtrimet_id'
        );
    }

    public function programet(): BelongsToMany
    {
        return $this->belongsToMany(
            ProgrametEStervitjes::class,
            'excs_program_kategoria', // tabela pivot që krijuam
            'kategoria_id',
            'program_id'
        )->withPivot('radha')->withTimestamps();
    }
}
