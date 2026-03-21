<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportSetting extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'business_id',
        'report_title',
        'business_name',
        'business_address',
        'business_phone',
        'show_logo',
        'show_address',
        'show_payment_breakdown',
        'currency_format',
        'footer_note',
    ];

    /**
     * Get the business that owns the report setting.
     */
    public function business(): BelongsTo
    {
        return $this->belongsTo(Business::class);
    }

    /**
     * Get or create report settings for a business.
     */
    public static function getForBusiness(int $businessId): self
    {
        return self::firstOrCreate(
            ['business_id' => $businessId],
            [
                'report_title' => 'Laporan Penjualan',
                'show_logo' => true,
                'show_address' => true,
                'show_payment_breakdown' => true,
                'currency_format' => 'Rp',
            ]
        );
    }
}
