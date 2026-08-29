<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class Appointment extends Model
{
    use HasFactory;

   protected $fillable = [
    'client_name',
    'client_email',
    'client_phone',
    'service_id',
    'date',
    'time',
    'status',
    'qr_code',
    'reminder_sent_at'
];

    protected $casts = [
        'date' => 'date',
        'scanned_at' => 'datetime',
        'reminder_sent_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function generateQrCode()
    {
        if (!$this->qr_code_hash) {
            $this->qr_code_hash = hash('sha256', $this->id . $this->user_id . $this->date . now());
            $this->save();
        }
        
        // Générer l'URL de vérification
        $url = route('qr.verify', $this->qr_code_hash);
        
        return QrCode::size(200)->generate($url);
    }

    public function getQrCodeUrlAttribute()
    {
        return route('qr.verify', $this->qr_code_hash);
    }

    public function isValidQrCode()
    {
        return $this->status === 'accepted' && 
               $this->qr_code_hash && 
               !$this->scanned_at &&
               $this->date >= today();
    }
}