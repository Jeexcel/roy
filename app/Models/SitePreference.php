<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SitePreference extends Model
{
    protected $fillable = [
        'site_title',
        'site_logo', 
        'favicon',
        'ceo_picture'
    ];

    protected $appends = [
        'logo_url',
        'favicon_url',
        'ceo_picture_url'
    ];

    public function getLogoUrlAttribute()
    {
        return $this->site_logo ? Storage::url($this->site_logo) : null;
    }

    public function getFaviconUrlAttribute()
    {
        return $this->favicon ? Storage::url($this->favicon) : null;
    }

    public function getCeoPictureUrlAttribute()
    {
        return $this->ceo_picture ? Storage::url($this->ceo_picture) : null;
    }
}
