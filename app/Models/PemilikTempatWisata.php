<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PemilikTempatWisata extends Model {
    use HasFactory;

    protected $table = 'pemilik_tempat_wisata';

    // Ini sudah benar
    protected $primaryKey = 'id';
    public $incrementing = true;

    protected $fillable = [
        'id_user',
        'jabatan',
        'nomor_telepon',
        'nama_organisasi',
        'alamat_bisnis',
        'npwp',
        'siu',
        'foto_organisasi',
        'status_akun',
        'catatan_revisi',
        'alasan_penolakan',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'verified_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function tempatWisata() {
        // PERBAIKAN: Harus 'pemilik_id' sesuai dengan nama kolom di database
        // Parameter: (ModelTujuan, Foreign_Key_di_tabel_Wisata, Local_Key_di_tabel_PTW)
        return $this->hasMany(TempatWisata::class, 'pemilik_id', 'id');
    }

    public function verifiedByAdmin() {
        return $this->belongsTo(User::class, 'verified_by', 'id_user');
    }

    /**
     * Normalize partner verification status across Indonesian, English, and legacy values.
     */
    public static function normalizeStatus(?string $rawStatus): string
    {
        $status = strtolower(trim((string) ($rawStatus ?? 'pending')));

        if (in_array($status, ['disetujui', 'approved', 'verified', 'aktif'], true)) {
            return 'disetujui';
        }

        if (in_array($status, ['ditolak', 'rejected'], true)) {
            return 'ditolak';
        }

        return 'pending';
    }

    /**
     * Resolve consistent status metadata (key, label, Tailwind classes, FontAwesome icon).
     *
     * @return array{key: string, label: string, class: string, icon: string}
     */
    public static function statusMeta(?string $rawStatus): array
    {
        $key = self::normalizeStatus($rawStatus);

        if ($key === 'disetujui') {
            return [
                'key'   => 'disetujui',
                'label' => 'Disetujui',
                'class' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                'icon'  => 'fa-check-circle text-emerald-600',
            ];
        }

        if ($key === 'ditolak') {
            return [
                'key'   => 'ditolak',
                'label' => 'Ditolak',
                'class' => 'bg-rose-50 text-rose-700 border-rose-200',
                'icon'  => 'fa-times-circle text-rose-600',
            ];
        }

        return [
            'key'   => 'pending',
            'label' => 'Menunggu Verifikasi',
            'class' => 'bg-amber-50 text-amber-700 border-amber-200',
            'icon'  => 'fa-clock text-amber-600',
        ];
    }

    /**
     * Get the normalized verification status for this partner profile.
     */
    public function normalizedStatus(): string
    {
        return self::normalizeStatus($this->status_akun);
    }

    /**
     * Determine whether this partner verification is approved.
     */
    public function isApproved(): bool
    {
        return $this->normalizedStatus() === 'disetujui';
    }

    /**
     * Determine whether this partner verification was rejected.
     */
    public function isRejected(): bool
    {
        return $this->normalizedStatus() === 'ditolak';
    }

    /**
     * Determine whether this partner verification is still pending.
     */
    public function isPending(): bool
    {
        return $this->normalizedStatus() === 'pending';
    }

    /**
     * Determine whether organization name or business address is missing or placeholder "-".
     */
    public function hasIncompleteOrganizationProfile(): bool
    {
        $org = trim((string) ($this->nama_organisasi ?? ''));
        $address = trim((string) ($this->alamat_bisnis ?? ''));

        return $org === '' || preg_match('/^-+$/', $org) === 1
            || $address === '' || preg_match('/^-+$/', $address) === 1;
    }
}