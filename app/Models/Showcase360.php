<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * Widok 360° na stronach „O nas” i „CertiCheck”, wgrywany osobno w panelu
 * (Admin → Prezentacja 360°), niezależnie od ogłoszeń. Jeden wiersz, id = 1.
 * Klatki i arkusze klatek powstają tym samym mechanizmem co w ogłoszeniach
 * (InteriorFrameExtractor + FrameSpriteBuilder).
 */
class Showcase360 extends Model
{
    protected $table = 'showcase_360';

    protected $fillable = [
        'exterior_video_path', 'exterior_frames_status', 'exterior_frames_count', 'exterior_frames_dir', 'exterior_frames_error', 'exterior_frames_meta',
        'interior_video_path', 'interior_frames_status', 'interior_frames_count', 'interior_frames_dir', 'interior_frames_error', 'interior_frames_meta',
        'interior_pano_path', 'label',
    ];

    protected $casts = [
        'exterior_frames_meta' => 'array',
        'interior_frames_meta' => 'array',
    ];

    /** Jedyny wiersz; null, gdy tabeli jeszcze nie ma (przed migracją). */
    public static function current(): ?self
    {
        try {
            if (!Schema::hasTable('showcase_360')) return null;
            return static::firstOrCreate(['id' => 1]);
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function hasFrames(string $side): bool
    {
        return in_array($side, ['exterior', 'interior'], true)
            && $this->{$side . '_frames_status'} === 'ready'
            && (int) $this->{$side . '_frames_count'} > 0
            && !empty($this->{$side . '_frames_dir'});
    }

    public function isProcessing(string $side): bool
    {
        return in_array($this->{$side . '_frames_status'}, ['pending', 'processing'], true);
    }

    /** Ten sam format co AboutShowcase::frames() dla ogłoszenia. */
    public function frames(string $side): ?array
    {
        if (!$this->hasFrames($side)) return null;
        $sprites = $this->frameSprites($side);
        $urls    = $sprites ? [] : $this->frameUrls($side);
        $count   = $sprites ? $sprites['n'] : count($urls);
        if ($count < 2) return null;
        return ['type' => 'frames', 'count' => $count, 'sprites' => $sprites, 'urls' => $urls];
    }

    public function frameUrls(string $side): array
    {
        $disk = Storage::disk('public');
        $dir  = $this->{$side . '_frames_dir'};
        $urls = [];
        for ($i = 1; $i <= (int) $this->{$side . '_frames_count'}; $i++) {
            $urls[] = $disk->url($dir . '/' . sprintf('frame_%03d.jpg', $i));
        }
        return $urls;
    }

    public function frameSprites(string $side): ?array
    {
        $meta = $this->{$side . '_frames_meta'};
        if (!$this->hasFrames($side) || !is_array($meta) || empty($meta['sheets']) || empty($meta['preview'])) return null;
        $disk = Storage::disk('public');
        $dir  = $this->{$side . '_frames_dir'};
        $v    = '?v=' . rawurlencode((string) ($meta['v'] ?? ''));
        return [
            'n' => (int) $meta['n'], 'w' => (int) $meta['w'], 'h' => (int) $meta['h'], 'per' => (int) $meta['per'],
            'pcols' => (int) $meta['pcols'], 'pw' => (int) $meta['pw'], 'ph' => (int) $meta['ph'],
            'preview' => $disk->url($dir . '/' . $meta['preview']) . $v,
            'sheets'  => array_map(fn ($f) => $disk->url($dir . '/' . $f) . $v, $meta['sheets']),
        ];
    }

    /** Wnętrze: klatki z filmu albo panorama sferyczna (adres przez serwer, ta sama domena dla WebGL). */
    public function interior(): ?array
    {
        if ($f = $this->frames('interior')) return $f;
        if ($this->interior_pano_path) {
            return ['type' => 'pano', 'src' => route('panorama.showcase') . '?v=' . $this->updated_at?->timestamp];
        }
        return null;
    }

    /** Pierwsza klatka obrotu jako zdjęcie zastępcze (pojedyncze klatki zostają obok arkuszy). */
    public function poster(): ?string
    {
        return $this->hasFrames('exterior') ? ($this->frameUrls('exterior')[0] ?? null) : null;
    }
}
