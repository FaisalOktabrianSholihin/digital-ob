<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    public const SHIFT = ['pagi' => 'Pagi', 'siang' => 'Siang', 'mingguan' => 'Mingguan'];

    protected $fillable = ['area_id', 'user_id', 'tanggal', 'periode', 'shift', 'catatan'];

    /** Kunci periode: harian = 2026-11-26, mingguan = 2026-W48 */
    public static function periode(string $frekuensi, ?Carbon $waktu = null): string
    {
        $waktu ??= now();

        return $frekuensi === 'mingguan' ? $waktu->format('o-\WW') : $waktu->toDateString();
    }

    /** Shift default berdasarkan jam: sebelum jam 12 = pagi */
    public static function shiftSekarang(): string
    {
        return now()->hour < 12 ? 'pagi' : 'siang';
    }

    public function area()
    {
        return $this->belongsTo(Area::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(SubmissionItem::class)->orderBy('urutan');
    }

    public function getShiftLabelAttribute(): string
    {
        return self::SHIFT[$this->shift] ?? $this->shift;
    }

    public function getTanggalFormatAttribute(): string
    {
        return Carbon::parse($this->tanggal)->translatedFormat('d M Y');
    }
}
