<?php
namespace App\Helpers;

use App\Models\Admin;
use App\Models\User;
use Filament\Facades\Filament;

trait HasAuthor
{
    public static function bootHasAuthor(): void{
        parent::creating(function($query){
            if ($query->user_id)
                return;
            $query->user_id = Filament::auth()->user()?->id ?? User::first()->id;
        });
        parent::saving(function($query){
            if ($query->admin_id)
                return;
            $query->user_id = Filament::auth()->user()?->id ?? User::first()->id;
        });
    }

    public function author(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}