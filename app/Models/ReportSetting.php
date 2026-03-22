<?php

namespace App\Models;

use App\Traits\BelongsToBusiness;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReportSetting extends Model
{
    use HasFactory, BelongsToBusiness;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'business_id',
        'report_title',
        'company_name',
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
     * 
     * This ensures that every business has default settings
     * without requiring manual setup.
     */
    public static function getForBusiness(int $businessId): self
    {
        return self::firstOrCreate(
            ['business_id' => $businessId],
            [
                'report_title' => 'Laporan Penjualan',
                'company_name' => null,
                'footer_note' => null,
            ]
        );
    }
}
