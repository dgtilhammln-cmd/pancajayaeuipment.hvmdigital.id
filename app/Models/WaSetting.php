<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class WaSetting extends Model
{
    protected $fillable = ['label', 'nomor_wa', 'template_pesan', 'is_active', 'is_primary', 'order'];

    protected $casts = [
        'is_active'  => 'boolean',
        'is_primary' => 'boolean',
        'order'      => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order')->orderBy('id');
    }

    /**
     * Get the primary WA setting
     */
    public static function primary(): ?static
    {
        return static::where('is_active', true)
            ->where('is_primary', true)
            ->first()
            ?? static::where('is_active', true)->orderBy('order')->first()
            ?? static::firstOrCreate(
                ['is_primary' => true],
                [
                    'label'          => 'Pak Yulius (Marketing)',
                    'nomor_wa'       => '082134000565',
                    'template_pesan' => 'Halo admin, saya ingin bertanya tentang [produk]',
                    'is_active'      => true,
                    'is_primary'     => true,
                    'order'          => 1
                ]
            );
    }

    /**
     * Atomic round-robin rotation across all active marketing WA numbers
     * User 1 -> No 1, User 2 -> No 2, User 3 -> No 1, dst.
     */
    public static function nextInRotation(): ?static
    {
        $active = static::active()->ordered()->get();
        if ($active->isEmpty()) {
            return static::primary();
        }
        if ($active->count() === 1) {
            return $active->first();
        }

        return \Illuminate\Support\Facades\DB::transaction(function () use ($active) {
            $row = Setting::where('key', 'wa_rotation_index')->lockForUpdate()->first();
            $currentIdx = $row ? (int) $row->value : 0;
            $selected = $active[$currentIdx % $active->count()];
            $nextIdx = ($currentIdx + 1) % $active->count();

            if ($row) {
                $row->update(['value' => (string) $nextIdx]);
            } else {
                Setting::create([
                    'key'   => 'wa_rotation_index',
                    'value' => (string) $nextIdx,
                    'type'  => 'text',
                    'group' => 'wa',
                ]);
            }

            return $selected;
        });
    }

    /**
     * Resolve marketing label by normalized 628... WA number
     */
    public static function findMarketingNameByNumber(?string $waNumber): ?string
    {
        if (empty($waNumber)) {
            return null;
        }
        $target = preg_replace('/[^0-9]/', '', $waNumber);
        if (str_starts_with($target, '0')) {
            $target = '62' . substr($target, 1);
        }

        foreach (static::ordered()->get() as $wa) {
            $num = preg_replace('/[^0-9]/', '', (string) $wa->nomor_wa);
            if (str_starts_with($num, '0')) {
                $num = '62' . substr($num, 1);
            }
            if ($num === $target) {
                return $wa->label;
            }
        }
        return null;
    }

    /**
     * Get formatted WA URL with encoded message
     */
    public function getWaUrlAttribute(): string
    {
        $nomor = preg_replace('/[^0-9]/', '', $this->nomor_wa);
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }
        return 'https://wa.me/' . $nomor . '?text=' . urlencode($this->template_pesan);
    }

    /**
     * Build WA URL with custom context
     */
    public function buildUrl(?string $product = null, ?string $customMessage = null): string
    {
        $nomor = preg_replace('/[^0-9]/', '', $this->nomor_wa);
        if (str_starts_with($nomor, '0')) {
            $nomor = '62' . substr($nomor, 1);
        }
        $message = $customMessage ?? str_replace(
            '[produk]',
            $product ?? 'produk Anda',
            $this->template_pesan
        );
        return 'https://wa.me/' . $nomor . '?text=' . urlencode($message);
    }
}
