<?php

namespace App\Http\Controllers;

use App\Models\PersonalBrandProcessStep;
use App\Models\PersonalBrandProfile;
use App\Models\PersonalBrandProject;
use App\Models\PersonalBrandService;
use App\Models\PersonalBrandSocialLink;
use App\Models\PersonalBrandStat;
use App\Models\PersonalBrandTestimonial;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class PersonalBrandController extends Controller
{
    /**
     * Display the personal branding content overview.
     */
    public function index()
    {
        $profile = $this->profile()
            ->loadCount([
                'stats',
                'services',
                'projects',
                'processSteps',
                'testimonials',
                'socialLinks',
            ])
            ->load([
                'stats',
                'services',
                'projects',
                'processSteps',
                'testimonials',
                'socialLinks',
            ]);

        return view('personal-brand.index', compact('profile'));
    }

    public function updateProfile(Request $request)
    {
        $profile = $this->profile();

        $validated = $request->validate([
            'brand_name' => ['required', 'string', 'max:255'],
            'initials' => ['nullable', 'string', 'max:10'],
            'page_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],
            'eyebrow' => ['nullable', 'string', 'max:255'],
            'headline' => ['required', 'string'],
            'subheadline' => ['nullable', 'string'],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hero_illustration' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'hero_note' => ['nullable', 'string', 'max:255'],
            'primary_cta_label' => ['nullable', 'string', 'max:255'],
            'primary_cta_url' => ['nullable', 'string', 'max:255'],
            'secondary_cta_label' => ['nullable', 'string', 'max:255'],
            'secondary_cta_url' => ['nullable', 'string', 'max:255'],
            'contact_eyebrow' => ['nullable', 'string', 'max:255'],
            'contact_headline' => ['nullable', 'string'],
            'contact_description' => ['nullable', 'string'],
            'contact_email' => ['nullable', 'email', 'max:255'],
        ]);

        $profile->update(array_merge($validated, [
            'hero_image_path' => $this->storeUploadedImage($request, 'hero_image', $profile->hero_image_path),
            'hero_illustration_path' => $this->storeUploadedImage($request, 'hero_illustration', $profile->hero_illustration_path),
        ]));

        return back()->with('success', 'Profil personal branding berhasil diperbarui.');
    }

    private function storeUploadedImage(Request $request, string $field, ?string $existingPath = null): ?string
    {
        if (! $request->hasFile($field)) {
            return $existingPath;
        }

        $path = $request->file($field)->store('personal-brand', 'public');

        if ($existingPath && Storage::disk('public')->exists($existingPath)) {
            Storage::disk('public')->delete($existingPath);
        }

        return $path;
    }

    public function storeStat(Request $request)
    {
        $this->profile()->stats()->create($request->validate([
            'value' => ['required', 'string', 'max:255'],
            'label' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]));

        return back()->with('success', 'Statistik berhasil ditambahkan.');
    }

    public function updateStat(Request $request, PersonalBrandStat $stat)
    {
        $stat->update($this->activePayload($request->validate([
            'value' => ['required', 'string', 'max:255'],
            'label' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]), $request));

        return back()->with('success', 'Statistik berhasil diperbarui.');
    }

    public function destroyStat(PersonalBrandStat $stat)
    {
        $stat->delete();

        return back()->with('success', 'Statistik berhasil dihapus.');
    }

    public function storeService(Request $request)
    {
        $this->profile()->services()->create($request->validate([
            'icon_key' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]));

        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function updateService(Request $request, PersonalBrandService $service)
    {
        $service->update($this->activePayload($request->validate([
            'icon_key' => ['nullable', 'string', 'max:255'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]), $request));

        return back()->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroyService(PersonalBrandService $service)
    {
        $service->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }

    public function storeProject(Request $request)
    {
        $this->profile()->projects()->create($this->projectPayload($request));

        return back()->with('success', 'Karya berhasil ditambahkan.');
    }

    public function updateProject(Request $request, PersonalBrandProject $project)
    {
        $project->update($this->projectPayload($request, true));

        return back()->with('success', 'Karya berhasil diperbarui.');
    }

    public function destroyProject(PersonalBrandProject $project)
    {
        $project->delete();

        return back()->with('success', 'Karya berhasil dihapus.');
    }

    public function storeProcessStep(Request $request)
    {
        $this->profile()->processSteps()->create($request->validate([
            'step_number' => ['required', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]));

        return back()->with('success', 'Langkah proses berhasil ditambahkan.');
    }

    public function updateProcessStep(Request $request, PersonalBrandProcessStep $processStep)
    {
        $processStep->update($this->activePayload($request->validate([
            'step_number' => ['required', 'string', 'max:10'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]), $request));

        return back()->with('success', 'Langkah proses berhasil diperbarui.');
    }

    public function destroyProcessStep(PersonalBrandProcessStep $processStep)
    {
        $processStep->delete();

        return back()->with('success', 'Langkah proses berhasil dihapus.');
    }

    public function storeTestimonial(Request $request)
    {
        $this->profile()->testimonials()->create($request->validate([
            'quote' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'person_name' => ['nullable', 'string', 'max:255'],
            'person_title' => ['nullable', 'string', 'max:255'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]));

        return back()->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function updateTestimonial(Request $request, PersonalBrandTestimonial $testimonial)
    {
        $testimonial->update($this->activePayload($request->validate([
            'quote' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'person_name' => ['nullable', 'string', 'max:255'],
            'person_title' => ['nullable', 'string', 'max:255'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]), $request));

        return back()->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function destroyTestimonial(PersonalBrandTestimonial $testimonial)
    {
        $testimonial->delete();

        return back()->with('success', 'Testimoni berhasil dihapus.');
    }

    public function storeSocialLink(Request $request)
    {
        $this->profile()->socialLinks()->create($request->validate([
            'platform' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]));

        return back()->with('success', 'Social link berhasil ditambahkan.');
    }

    public function updateSocialLink(Request $request, PersonalBrandSocialLink $socialLink)
    {
        $socialLink->update($this->activePayload($request->validate([
            'platform' => ['required', 'string', 'max:255'],
            'url' => ['required', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]), $request));

        return back()->with('success', 'Social link berhasil diperbarui.');
    }

    public function destroySocialLink(PersonalBrandSocialLink $socialLink)
    {
        $socialLink->delete();

        return back()->with('success', 'Social link berhasil dihapus.');
    }

    private function profile(): PersonalBrandProfile
    {
        $profile = PersonalBrandProfile::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->first();

        if ($profile) {
            return $profile;
        }

        return PersonalBrandProfile::query()->create([
            'brand_name' => 'Nama Anda',
            'initials' => 'NA',
            'headline' => 'Membangun kepercayaan lewat strategi, desain, dan eksekusi yang rapi.',
            'is_active' => true,
        ]);
    }

    private function activePayload(array $payload, Request $request): array
    {
        return array_merge($payload, [
            'sort_order' => (int) ($payload['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);
    }

    private function projectPayload(Request $request, bool $includeActive = false): array
    {
        $payload = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'result_label' => ['nullable', 'string', 'max:255'],
            'tags' => ['nullable', 'string'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
        ]);

        $payload['tags'] = collect(explode(',', (string) Arr::get($payload, 'tags')))
            ->map(fn ($tag) => trim($tag))
            ->filter()
            ->values()
            ->all();
        $payload['sort_order'] = (int) ($payload['sort_order'] ?? 0);

        if ($includeActive) {
            $payload['is_active'] = $request->boolean('is_active');
            $payload['is_featured'] = $request->boolean('is_featured');
        }

        return $payload;
    }
}
