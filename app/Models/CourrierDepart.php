<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourrierDepart extends Model
{
    protected $table = 'courriers_depart';
    
    protected $fillable = [
        'reference', 'objet', 'destinataire',
        'date_depart', 'priorite', 'statut',
        'fichier', 'user_id'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}