<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeminarQuiz extends Model
{
    use HasFactory, HasUuids;

    /**
     * Nama tabel di database.
     */
    protected $table = 'seminar_quizzes';

    /**
     * Kolom yang dapat diisi secara massal.
     * Disesuaikan dengan kebutuhan soal pilihan ganda (A, B, C, D).
     */
    protected $fillable = [
        'seminar_id',
        'question',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
        'points',
    ];

    /**
     * Casting data untuk konsistensi tipe.
     */
    protected $casts = [
        'points' => 'integer',
    ];

    /**
     * Relasi: Setiap soal kuis dimiliki oleh satu Seminar.
     */
    public function seminar(): BelongsTo
    {
        return $this->belongsTo(Seminar::class, 'seminar_id');
    }
}
