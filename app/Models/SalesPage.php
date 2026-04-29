<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'product_name', 'description', 'key_features', 'target_audience',
        'price', 'unique_selling_points', 'headline', 'subheadline',
        'generated_description', 'benefits', 'features_breakdown',
        'social_proof_placeholder', 'pricing_display', 'cta_text', 'template'
    ];

    protected $casts = [
        'key_features' => 'array',
        'benefits' => 'array',
        'features_breakdown' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}