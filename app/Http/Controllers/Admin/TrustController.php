<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Handover;
use App\Models\Review;
use App\Models\SiteSetting;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

/**
 * Admin → Opinie i wydania: zdjęcia z wydań aut, opinie z Google i ocena Google
 * na stronie głównej (projekt klienta „Strona główna V3”, 8.12.2026).
 */
class TrustController extends Controller
{
    /** Klucz pamięci podręcznej sekcji zaufania na stronie głównej (HomeController). */
    public const CACHE_KEY = 'home.trust';

    private const PHOTO_MAX_WIDTH = 1200;

    public function index()
    {
        return view('admin.trust.index', [
            'handovers' => Handover::orderBy('sort_order')->orderByDesc('id')->get(),
            'reviews' => Review::orderBy('sort_order')->orderByDesc('id')->get(),
            'settings' => SiteSetting::values(),
        ]);
    }

    public function settings(Request $request): RedirectResponse
    {
        $request->merge(['google_rating' => str_replace(',', '.', (string) $request->input('google_rating'))]);
        $data = $request->validate([
            'google_rating' => 'nullable|numeric|between:1,5',
            'google_count' => 'nullable|integer|min:0|max:100000',
            'google_url' => 'nullable|url|max:500',
            'facebook_url' => 'nullable|url|max:500',
        ]);
        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(['key' => $key], ['value' => $value === '' ? null : $value]);
        }
        return $this->done('Zapisano ocenę i linki.');
    }

    public function storeHandover(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png,webp|max:20480',
            'caption' => 'nullable|string|max:80',
        ]);
        Handover::create([
            'image_path' => $this->storePhoto($request->file('photo')),
            'caption' => $data['caption'] ?? null,
            'sort_order' => (int) Handover::min('sort_order') - 1,
        ]);
        return $this->done('Dodano zdjęcie. Jest pierwsze na liście.');
    }

    public function updateHandover(Request $request, Handover $handover): RedirectResponse
    {
        $data = $request->validate(['caption' => 'nullable|string|max:80']);
        $handover->update(['caption' => $data['caption'] ?? null, 'is_visible' => $request->boolean('is_visible')]);
        return $this->done('Zapisano zdjęcie.');
    }

    public function moveHandover(Request $request, Handover $handover): RedirectResponse
    {
        $this->move(Handover::class, $handover, $request->input('kierunek'));
        return $this->done('Zmieniono kolejność.');
    }

    public function destroyHandover(Handover $handover): RedirectResponse
    {
        if ($handover->isStoredFile()) {
            Storage::disk('public')->delete($handover->image_path);
        }
        $handover->delete();
        return $this->done('Usunięto zdjęcie.');
    }

    public function storeReview(Request $request): RedirectResponse
    {
        Review::create($this->reviewData($request) + ['sort_order' => (int) Review::max('sort_order') + 1]);
        return $this->done('Dodano opinię. Jest ostatnia na liście.');
    }

    public function updateReview(Request $request, Review $review): RedirectResponse
    {
        $review->update($this->reviewData($request) + ['is_visible' => $request->boolean('is_visible')]);
        return $this->done('Zapisano opinię.');
    }

    public function moveReview(Request $request, Review $review): RedirectResponse
    {
        $this->move(Review::class, $review, $request->input('kierunek'));
        return $this->done('Zmieniono kolejność.');
    }

    public function destroyReview(Review $review): RedirectResponse
    {
        $review->delete();
        return $this->done('Usunięto opinię.');
    }

    private function reviewData(Request $request): array
    {
        return $request->validate([
            'author' => 'required|string|max:80',
            'rating' => 'required|integer|between:1,5',
            'body' => 'required|string|max:2000',
        ]);
    }

    private function done(string $message): RedirectResponse
    {
        Cache::forget(self::CACHE_KEY);
        return back()->with('success', $message);
    }

    /** Zamienia element z sąsiadem wyżej albo niżej i numeruje listę od nowa. */
    private function move(string $model, Model $item, ?string $direction): void
    {
        $list = $model::orderBy('sort_order')->orderByDesc('id')->get()->all();
        $from = collect($list)->search(fn (Model $row) => $row->is($item));
        $to = $direction === 'gora' ? $from - 1 : $from + 1;
        if ($from === false || !isset($list[$to])) return;

        [$list[$from], $list[$to]] = [$list[$to], $list[$from]];
        foreach ($list as $position => $row) {
            if ($row->sort_order !== $position + 1) $row->update(['sort_order' => $position + 1]);
        }
    }

    /** Obraca wg EXIF, zmniejsza do 1200 px szerokości i zapisuje jako WebP na dysku `public` (R2). */
    private function storePhoto(UploadedFile $file): string
    {
        $image = @imagecreatefromstring((string) file_get_contents($file->getRealPath()));
        if (!$image) {
            throw ValidationException::withMessages(['photo' => 'Nie udało się odczytać zdjęcia. Wgraj plik JPG, PNG albo WebP.']);
        }
        if (!imageistruecolor($image)) imagepalettetotruecolor($image);

        if ($file->getMimeType() === 'image/jpeg' && function_exists('exif_read_data')) {
            $orientation = (int) (@exif_read_data($file->getRealPath())['Orientation'] ?? 1);
            $angle = [3 => 180, 6 => -90, 8 => 90][$orientation] ?? 0;   // imagerotate obraca przeciwnie do wskazówek zegara
            if ($angle) $image = imagerotate($image, $angle, 0);
        }
        if (imagesx($image) > self::PHOTO_MAX_WIDTH) {
            $image = imagescale($image, self::PHOTO_MAX_WIDTH, -1, IMG_BICUBIC);
        }

        ob_start();
        imagewebp($image, null, 80);
        $data = ob_get_clean();
        imagedestroy($image);

        $path = 'wydania/' . Str::uuid() . '.webp';
        if (!Storage::disk('public')->put($path, $data)) {
            throw ValidationException::withMessages(['photo' => 'Nie udało się zapisać zdjęcia. Spróbuj jeszcze raz.']);
        }
        return $path;
    }
}
