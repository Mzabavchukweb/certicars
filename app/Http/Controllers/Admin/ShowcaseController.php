<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Jobs\ExtractShowcaseFramesJob;
use App\Models\ErrorLog;
use App\Models\Showcase360;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

/**
 * Admin → Prezentacja 360°: widok 360° na „O nas” i „CertiCheck”, wgrywany osobno
 * (nie z ogłoszenia). Pliki idą tym samym kanałem co w ogłoszeniach
 * (/admin/uploads/chunk → tmp-uploads/{user}), tu są przypinane do prezentacji.
 */
class ShowcaseController extends Controller
{
    private const FIELDS = ['exterior_video_file', 'interior_video_file', 'pano360_image'];

    public function index()
    {
        $s = Showcase360::current();
        abort_unless($s, 500, 'Brak tabeli showcase_360 — uruchom migracje.');
        return view('admin.showcase.index', ['s' => $s]);
    }

    /** Stan przetwarzania (odświeżany na stronie co kilka sekund). */
    public function status()
    {
        $s = Showcase360::current();
        $out = [];
        foreach (['exterior', 'interior'] as $side) {
            $out[$side] = ['status' => $s?->{$side . '_frames_status'}, 'count' => $s?->{$side . '_frames_count'}, 'error' => $s?->{$side . '_frames_error'}];
        }
        $out['pano'] = (bool) $s?->interior_pano_path;
        return response()->json($out);
    }

    public function attach(Request $request)
    {
        $field = (string) $request->input('field');
        $path  = (string) $request->input('path');
        if (!in_array($field, self::FIELDS, true) || !$this->isOwnTempPath($path)) {
            return response()->json(['success' => false, 'message' => 'Nieprawidłowy plik.'], 422);
        }
        $s = Showcase360::current();
        $disk = Storage::disk('public');

        if ($field === 'pano360_image') {
            $dest = 'showcase/pano/' . basename($path);
            if (!$this->moveStored($path, $dest)) {
                return response()->json(['success' => false, 'message' => 'Nie udało się zapisać panoramy.'], 500);
            }
            if ($s->interior_pano_path && $s->interior_pano_path !== $dest) $disk->delete($s->interior_pano_path);
            // panorama zastępuje wnętrze z filmu
            $this->clearSide($s, 'interior');
            $s->forceFill(['interior_pano_path' => $dest])->save();
            return response()->json(['success' => true]);
        }

        $side = $field === 'interior_video_file' ? 'interior' : 'exterior';
        $dest = 'showcase/' . $side . '_video/' . basename($path);
        if (!$this->moveStored($path, $dest)) {
            return response()->json(['success' => false, 'message' => 'Nie udało się zapisać filmu.'], 500);
        }
        $this->clearSide($s, $side);
        if ($side === 'interior' && $s->interior_pano_path) {
            $disk->delete($s->interior_pano_path);
            $s->interior_pano_path = null;
        }
        $framesDir = 'showcase/' . $side . '_frames/' . now()->format('YmdHis');
        $s->forceFill([
            $side . '_video_path' => $dest, $side . '_frames_status' => 'pending', $side . '_frames_count' => null,
            $side . '_frames_dir' => $framesDir, $side . '_frames_error' => null, $side . '_frames_meta' => null,
        ])->save();
        ExtractShowcaseFramesJob::dispatch($side, $dest, $framesDir);
        return response()->json(['success' => true]);
    }

    /** Podpis pod widokiem na „O nas” (np. model auta). */
    public function label(Request $request)
    {
        $data = $request->validate(['label' => 'nullable|string|max:80']);
        Showcase360::current()->forceFill(['label' => trim((string) ($data['label'] ?? '')) ?: null])->save();
        return back()->with('success', 'Zapisano podpis.');
    }

    /** Usuwa widok z jednej strony prezentacji: strony wracają do 360° z ogłoszenia. */
    public function clear(Request $request)
    {
        $side = (string) $request->input('side');
        abort_unless(in_array($side, ['exterior', 'interior'], true), 422);
        $s = Showcase360::current();
        $this->clearSide($s, $side);
        if ($side === 'interior' && $s->interior_pano_path) {
            Storage::disk('public')->delete($s->interior_pano_path);
            $s->interior_pano_path = null;
        }
        $s->save();
        return back()->with('success', $side === 'exterior' ? 'Usunięto widok z zewnątrz.' : 'Usunięto widok wnętrza.');
    }

    private function clearSide(Showcase360 $s, string $side): void
    {
        $disk = Storage::disk('public');
        if ($old = $s->{$side . '_video_path'}) $disk->delete($old);
        if ($dir = $s->{$side . '_frames_dir'}) {
            try { foreach ($disk->files($dir) as $f) $disk->delete($f); } catch (\Throwable $e) {}
        }
        foreach (['video_path', 'frames_status', 'frames_count', 'frames_dir', 'frames_error', 'frames_meta'] as $k) {
            $s->{$side . '_' . $k} = null;
        }
        Cache::forget('about.showcase');
    }

    private function isOwnTempPath($p): bool
    {
        $dir = 'tmp-uploads/' . (int) auth()->id();
        return is_string($p)
            && preg_match('~^' . preg_quote($dir, '~') . '/[A-Za-z0-9]+\.[A-Za-z0-9]{2,5}$~', $p)
            && Storage::disk('public')->exists($p);
    }

    /** Jak CarController::moveStored: strumień zamiast copy(), bo R2 nie obsługuje kopiowania po stronie serwera. */
    private function moveStored(string $from, string $to): bool
    {
        $disk = Storage::build(array_merge(config('filesystems.disks.public'), ['throw' => true]));
        $stream = null;
        try {
            $stream = $disk->readStream($from);
            if (!is_resource($stream)) throw new \RuntimeException('nie udało się otworzyć pliku źródłowego');
            $disk->writeStream($to, $stream);
            if (is_resource($stream)) { fclose($stream); $stream = null; }
            if (!$disk->exists($to)) throw new \RuntimeException('plik docelowy nie powstał');
            try { $disk->delete($from); } catch (\Throwable $e) {}
            return true;
        } catch (\Throwable $e) {
            if (is_resource($stream)) fclose($stream);
            ErrorLog::record('storage.move', "Prezentacja 360: nie udało się przenieść {$from} → {$to}: " . $e->getMessage(), ['exception' => get_class($e)]);
            return false;
        }
    }
}
