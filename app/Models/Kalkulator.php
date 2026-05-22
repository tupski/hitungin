<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kalkulator extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'kalkulator';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'kategori_id',
        'nama',
        'slug',
        'deskripsi_singkat',
        'deskripsi',
        'schema_input',
        'meta_title',
        'meta_description',
        'unggulan',
        'aktif',
        'urutan',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'schema_input' => 'array',
            'aktif' => 'boolean',
            'unggulan' => 'boolean',
        ];
    }

    /**
     * Get the category that owns the calculator.
     */
    public function kategori()
    {
        return $this->belongsTo(KategoriKalkulator::class, 'kategori_id');
    }

    /**
     * Scope a query to only include active calculators.
     */
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    /**
     * Scope a query to only include featured calculators.
     */
    public function scopeUnggulan($query)
    {
        return $query->where('unggulan', true);
    }

    /**
     * Scope a query to filter calculators by category.
     */
    public function scopeByKategori($query, $kategoriId)
    {
        return $query->where('kategori_id', $kategoriId);
    }

    /**
     * Get the service class attribute based on calculator slug.
     *
     * This accessor determines which service class should handle
     * the calculation logic for this calculator.
     *
     * @return string
     */
    public function getServiceClassAttribute(): string
    {
        // Convert slug to StudlyCase and append 'Service'
        // Example: 'kpr-calculator' -> 'KprCalculatorService'
        $className = Str::studly($this->slug) . 'Service';

        // Return the fully qualified class name
        return "App\\Services\\Calculator\\{$className}";
    }
}
