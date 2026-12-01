<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Submission extends Model
{
    public const SHIFT = ['pagi' => 'Pagi', 'siang' => 'Siang', 'mingguan' => 'Mingguan'];

    protected $fillable = ['area_id', 'user_id', 'tanggal', 'periode', 'shift', 'catatan', 'foto'];

    /** Batas jam shift (menit sejak 00:00, WIB): pagi 05.00–11.00, siang 11.01–17.00 */
    public const JAM_PAGI = [5 * 60, 11 * 60];          // 05:00 s/d 11:00
    public const JAM_SIANG = [11 * 60 + 1, 17 * 60];    // 11:01 s/d 17:00

    /** Kunci periode: harian = 2026-11-26, mingguan = 2026-W48 */
    public static function periode(string $frekuensi, ?Carbon $waktu = null): string
    {
        $waktu ??= now();

        return $frekuensi === 'mingguan' ? $waktu->format('o-\WW') : $waktu->toDateString();
    }

    /** Shift yang sedang berlaku. null = di luar jam kerja (sebelum 05.00 / setelah 17.00) */
    public static function shiftSekarang(?Carbon $waktu = null): ?string
    {
        $waktu ??= now();
        $menit = $waktu->hour * 60 + $waktu->minute;

        if ($menit >= self::JAM_PAGI[0] && $menit <= self::JAM_PAGI[1]) {
            return 'pagi';
        }
        if ($menit >= self::JAM_SIANG[0] && $menit <= self::JAM_SIANG[1]) {
            return 'siang';
        }

        return null;
    }

    /** Apakah batas waktu shift hari ini sudah lewat (untuk status "Terlewat" di dashboard) */
    public static function batasLewat(string $shift, ?Carbon $waktu = null): bool
    {
        $waktu ??= now();
        $menit = $waktu->hour * 60 + $waktu->minute;
        $batas = $shift === 'pagi' ? self::JAM_PAGI[1] : self::JAM_SIANG[1];

        return $menit > $batas;
    }

    public function getFotoUrlAttribute(): ?string
    {
        return $this->foto ? route('riwayat.foto', $this) : null;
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
