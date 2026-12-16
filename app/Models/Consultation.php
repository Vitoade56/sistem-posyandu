<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    //
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'child_id',
        'user_id',
        'tanggal_konsultasi',
        'judul_konsultasi',
        'pertanyaan',
        'jawaban_bidan',
        'status',
    ];

    protected $casts = [
        'tanggal_konsultasi' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function child()
    {
        return $this->belongsTo(Child::class);
    }
}