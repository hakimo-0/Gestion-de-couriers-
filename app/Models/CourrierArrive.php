<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourrierArrive extends Model
{
    protected $table = 'courriers_arrive';
    
    protected $fillable = [
        'reference', 'objet', 'expediteur',
        'date_arrivee', 'priorite', 'statut',
        'fichier', 'user_id', 'courrier_depart_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
