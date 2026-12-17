<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TiketInfrastruktur extends Model
{
    protected $table = 'tiket_infrastruktur';

    public const TARGET_TYPES = ['odp', 'odc', 'olt'];

    public const KATEGORI_LIST = [
        'LOS / Kabel Putus',
        'Redaman Tinggi',
        'Splitter Rusak',
        'Port PON / SFP Bermasalah',
        'Power / Listrik OLT Mati',
        'Maintenance Preventif',
        'Lainnya',
    ];

    public const PRIORITAS_LIST = [
        'normal' => 'Normal',
        'high' => 'High',
        'critical' => 'Critical',
    ];

    protected $fillable = [
        'kode_tiket',
        'target_type',
        'target_id',
        'kategori_gangguan',
        'prioritas',
        'keterangan',
        'redaman_awal',
        'foto_awal',
        'affected_customers_count',
        'status',
        'root_cause',
        'tindakan_perbaikan',
        'redaman_akhir',
        'foto_selesai',
        'alasan_batal',
        'old_modem_detail_id',
        'old_modem_status',
        'new_modem_detail_id',
        'material_digunakan',
        'opened_by',
        'teknisi_id',
        'closed_by',
        'cancelled_by',
        'opened_at',
        'closed_at',
        'cancelled_at',
    ];

    protected $casts = [
        'opened_at' => 'datetime',
        'closed_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'affected_customers_count' => 'integer',
        'old_modem_status' => 'integer',
        'material_digunakan' => 'array',
    ];

    public function openedBy()
    {
        return $this->belongsTo(User::class, 'opened_by');
    }

    public function teknisi()
    {
        return $this->belongsTo(User::class, 'teknisi_id');
    }

    public function closedBy()
    {
        return $this->belongsTo(User::class, 'closed_by');
    }

    public function cancelledBy()
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function oldModemDetail()
    {
        return $this->belongsTo(ModemDetail::class, 'old_modem_detail_id');
    }

    public function newModemDetail()
    {
        return $this->belongsTo(ModemDetail::class, 'new_modem_detail_id');
    }

    public function oltTarget()
    {
        return $this->belongsTo(Lokasi::class, 'target_id');
    }

    public function odcTarget()
    {
        return $this->belongsTo(ODC::class, 'target_id');
    }

    public function odpTarget()
    {
        return $this->belongsTo(ODP::class, 'target_id');
    }

    public function getTargetModelAttribute()
    {
        return match ($this->target_type) {
            'olt' => $this->oltTarget,
            'odc' => $this->odcTarget,
            'odp' => $this->odpTarget,
            default => null,
        };
    }

    public function getTargetNameAttribute(): string
    {
        return match ($this->target_type) {
            'olt' => $this->oltTarget?->nama_lokasi ?? ('OLT #' . $this->target_id),
            'odc' => $this->odcTarget?->nama_odc ?? ('ODC #' . $this->target_id),
            'odp' => $this->odpTarget?->nama_odp ?? ('ODP #' . $this->target_id),
            default => strtoupper((string) $this->target_type) . ' #' . $this->target_id,
        };
    }

    public function getTargetGpsAttribute(): ?string
    {
        return $this->target_model?->gps;
    }

    public function getTargetHierarchyAttribute(): string
    {
        if ($this->target_type === 'olt') {
            $olt = $this->oltTarget;
            if (!$olt) {
                return 'OLT #' . $this->target_id;
            }
            $server = $olt->server?->lokasi_server;

            return $server ? "{$server} › {$olt->nama_lokasi}" : $olt->nama_lokasi;
        }

        if ($this->target_type === 'odc') {
            $odc = $this->odcTarget;
            if (!$odc) {
                return 'ODC #' . $this->target_id;
            }
            $parts = array_filter([
                $odc->olt?->server?->lokasi_server,
                $odc->olt?->nama_lokasi,
                $odc->nama_odc,
            ]);

            return implode(' › ', $parts) ?: ('ODC #' . $this->target_id);
        }

        if ($this->target_type === 'odp') {
            $odp = $this->odpTarget;
            if (!$odp) {
                return 'ODP #' . $this->target_id;
            }
            $parts = array_filter([
                $odp->odc?->olt?->server?->lokasi_server,
                $odp->odc?->olt?->nama_lokasi,
                $odp->odc?->nama_odc,
                $odp->nama_odp,
            ]);

            return implode(' › ', $parts) ?: ('ODP #' . $this->target_id);
        }

        return '-';
    }

    public function getDurationLabelAttribute(): string
    {
        if (!$this->closed_at) {
            return '-';
        }

        $start = $this->opened_at ?? $this->created_at;
        if (!$start) {
            return '-';
        }

        $minutes = max(0, (int) $start->diffInMinutes($this->closed_at));
        if ($minutes < 60) {
            return $minutes . ' menit';
        }

        $hours = intdiv($minutes, 60);
        $remMinutes = $minutes % 60;
        if ($hours < 24) {
            return $remMinutes > 0 ? "{$hours} jam {$remMinutes} menit" : "{$hours} jam";
        }

        $days = intdiv($hours, 24);
        $remHours = $hours % 24;

        return $remHours > 0 ? "{$days} hari {$remHours} jam" : "{$days} hari";
    }

    public static function generateKodeTiket(string $type): string
    {
        $prefix = 'INF-' . strtoupper($type) . '-' . now()->format('Ymd') . '-';
        $latest = static::where('kode_tiket', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->value('kode_tiket');

        $nextNumber = 1;
        if ($latest && preg_match('/(\d+)$/', $latest, $matches)) {
            $nextNumber = ((int) $matches[1]) + 1;
        }

        return $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);
    }

    public static function countAffectedCustomers(string $type, int $targetId): int
    {
        if ($type === 'odp') {
            return Customer::where('lokasi_id', $targetId)
                ->whereIn('status_id', [3, 9])
                ->count();
        }

        if ($type === 'odc') {
            return Customer::whereIn('lokasi_id', ODP::where('odc_id', $targetId)->select('id'))
                ->whereIn('status_id', [3, 9])
                ->count();
        }

        if ($type === 'olt') {
            $odcIds = ODC::where('lokasi_id', $targetId)->select('id');

            return Customer::whereIn('lokasi_id', ODP::whereIn('odc_id', $odcIds)->select('id'))
                ->whereIn('status_id', [3, 9])
                ->count();
        }

        return 0;
    }

    public static function resolveTarget(string $type, int $targetId): Lokasi|ODC|ODP
    {
        return match ($type) {
            'odp' => ODP::with(['odc.olt.server'])->findOrFail($targetId),
            'odc' => ODC::with(['olt.server'])->findOrFail($targetId),
            'olt' => Lokasi::with(['server'])->findOrFail($targetId),
            default => abort(404, 'Tipe infrastruktur tidak valid'),
        };
    }
}
