<?php

namespace App\Jobs;

use App\Models\Showcase360;
use App\Services\InteriorFrameExtractor;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/** Klatki 360° z filmu dla prezentacji na „O nas” i „CertiCheck” (jak ExtractExteriorFramesJob dla ogłoszeń). */
class ExtractShowcaseFramesJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $timeout = 900;
    public int $tries = 1;

    public function __construct(public string $side, public string $videoPath, public string $framesDir) {}

    public function handle(InteriorFrameExtractor $extractor): void
    {
        $s = Showcase360::current();
        if (!$s || !in_array($this->side, ['exterior', 'interior'], true)) return;
        $p = $this->side . '_frames_';
        $s->forceFill([$p . 'status' => 'processing', $p . 'error' => null, $p . 'meta' => null])->save();
        try {
            $count = $extractor->extract($this->videoPath, $this->framesDir);
            $s->refresh()->forceFill([
                $p . 'status' => 'ready', $p . 'count' => $count, $p . 'meta' => $extractor->lastSpriteMeta,
                $p . 'dir' => $this->framesDir, $p . 'error' => null,
            ])->save();
            Log::info('showcase.job.ready', ['side' => $this->side, 'count' => $count]);
        } catch (\Throwable $e) {
            $s->refresh()->forceFill([$p . 'status' => 'failed', $p . 'error' => mb_substr($e->getMessage(), 0, 500)])->save();
            Log::error('showcase.job.failed', ['side' => $this->side, 'error' => $e->getMessage()]);
        }
    }

    public function failed(\Throwable $e): void
    {
        if ($s = Showcase360::current()) {
            $s->forceFill([$this->side . '_frames_status' => 'failed', $this->side . '_frames_error' => mb_substr($e->getMessage(), 0, 500)])->save();
        }
    }
}
