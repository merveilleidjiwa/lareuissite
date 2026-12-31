<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    protected $fillable = ['image', 'statut'];

    /** Image pour téléphone (facultative), rangée dans slides/{id}/mobile : aucune colonne en base. */
    public function imageMobile(): ?string
    {
        return \Illuminate\Support\Facades\Storage::disk('public')->files("slides/{$this->id}/mobile")[0] ?? null;
    }
}
