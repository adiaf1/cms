@extends('layouts.app')

@section('content')
@php
    $sectionCard = function ($title, $subtitle = null) {
        return '<div class="card-header d-flex flex-column flex-md-row justify-content-between gap-2"><div><h5 class="mb-1">'.$title.'</h5>'.($subtitle ? '<p class="mb-0 text-muted">'.$subtitle.'</p>' : '').'</div></div>';
    };

    $resolveImageUrl = function (?string $path, string $fallback): string {
        if ($path && preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }

        if ($path && Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path);
        }

        if ($path && file_exists(public_path($path))) {
            return asset($path);
        }

        return asset($fallback);
    };

    $heroImagePreview = $resolveImageUrl($profile->hero_image_path, 'assets/img/pages/profile-banner.png');
    $heroIllustrationPreview = $resolveImageUrl($profile->hero_illustration_path, 'assets/img/illustrations/man-with-laptop.png');
@endphp

<div class="container-xxl flex-grow-1 container-p-y">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 py-4 mb-4">
        <div>
            <h4 class="mb-1">Personal Branding</h4>
            <p class="mb-0 text-muted">Edit dan tambah konten yang tampil di halaman publik.</p>
        </div>
        <a href="{{ url('/') }}" target="_blank" class="btn btn-primary">
            <i class="bx bx-link-external me-1"></i>
            Lihat Halaman
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('personal-brand.profile.update') }}" enctype="multipart/form-data" class="card mb-4">
        @csrf
        @method('PUT')
        {!! $sectionCard('Profil Utama', 'Konten hero, CTA, gambar, dan kontak utama.') !!}
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-4">
                    <label class="form-label">Nama Brand</label>
                    <input type="text" name="brand_name" class="form-control" value="{{ old('brand_name', $profile->brand_name) }}" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Initial</label>
                    <input type="text" name="initials" class="form-control" value="{{ old('initials', $profile->initials) }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Judul Halaman</label>
                    <input type="text" name="page_title" class="form-control" value="{{ old('page_title', $profile->page_title) }}">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Meta Description</label>
                    <textarea name="meta_description" class="form-control" rows="2">{{ old('meta_description', $profile->meta_description) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Eyebrow Hero</label>
                    <input type="text" name="eyebrow" class="form-control" value="{{ old('eyebrow', $profile->eyebrow) }}">
                </div>
                <div class="col-md-8">
                    <label class="form-label">Headline</label>
                    <textarea name="headline" class="form-control" rows="2" required>{{ old('headline', $profile->headline) }}</textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Subheadline</label>
                    <textarea name="subheadline" class="form-control" rows="3">{{ old('subheadline', $profile->subheadline) }}</textarea>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hero Background</label>
                    <input type="file" name="hero_image" class="form-control" accept="image/*">
                    <div class="mt-2">
                        <img src="{{ $heroImagePreview }}" alt="Hero background preview" class="img-fluid rounded border" style="max-height: 140px; object-fit: cover;">
                    </div>
                    <small class="text-muted">Biarkan kosong untuk tetap memakai gambar saat ini.</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hero Illustration</label>
                    <input type="file" name="hero_illustration" class="form-control" accept="image/*">
                    <div class="mt-2">
                        <img src="{{ $heroIllustrationPreview }}" alt="Hero illustration preview" class="img-fluid rounded border" style="max-height: 140px; object-fit: cover;">
                    </div>
                    <small class="text-muted">Biarkan kosong untuk tetap memakai gambar saat ini.</small>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Hero Note</label>
                    <input type="text" name="hero_note" class="form-control" value="{{ old('hero_note', $profile->hero_note) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Primary CTA Label</label>
                    <input type="text" name="primary_cta_label" class="form-control" value="{{ old('primary_cta_label', $profile->primary_cta_label) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Primary CTA URL</label>
                    <input type="text" name="primary_cta_url" class="form-control" value="{{ old('primary_cta_url', $profile->primary_cta_url) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Secondary CTA Label</label>
                    <input type="text" name="secondary_cta_label" class="form-control" value="{{ old('secondary_cta_label', $profile->secondary_cta_label) }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Secondary CTA URL</label>
                    <input type="text" name="secondary_cta_url" class="form-control" value="{{ old('secondary_cta_url', $profile->secondary_cta_url) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Contact Eyebrow</label>
                    <input type="text" name="contact_eyebrow" class="form-control" value="{{ old('contact_eyebrow', $profile->contact_eyebrow) }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Email Kontak</label>
                    <input type="email" name="contact_email" class="form-control" value="{{ old('contact_email', $profile->contact_email) }}">
                </div>
                <div class="col-md-12">
                    <label class="form-label">Contact Headline</label>
                    <textarea name="contact_headline" class="form-control" rows="2">{{ old('contact_headline', $profile->contact_headline) }}</textarea>
                </div>
                <div class="col-md-12">
                    <label class="form-label">Contact Description</label>
                    <textarea name="contact_description" class="form-control" rows="2">{{ old('contact_description', $profile->contact_description) }}</textarea>
                </div>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">
                <i class="bx bx-save me-1"></i>
                Simpan Profil
            </button>
        </div>
    </form>

    <div class="row g-4">
        <div class="col-xl-6">
            <div class="card h-100">
                {!! $sectionCard('Statistik', 'Angka ringkas di bawah hero.') !!}
                <div class="card-body">
                    <form method="POST" action="{{ route('personal-brand.stats.store') }}" class="row g-2 mb-4">
                        @csrf
                        <div class="col-md-3"><input name="value" class="form-control" placeholder="24+" required></div>
                        <div class="col-md-6"><input name="label" class="form-control" placeholder="Label" required></div>
                        <div class="col-md-2"><input name="sort_order" type="number" class="form-control" placeholder="Urut"></div>
                        <div class="col-md-1"><button class="btn btn-primary w-100" title="Tambah"><i class="bx bx-plus"></i></button></div>
                    </form>
                    @foreach($profile->stats as $stat)
                        <form method="POST" action="{{ route('personal-brand.stats.update', $stat) }}" class="row g-2 align-items-center mb-2">
                            @csrf
                            @method('PUT')
                            <div class="col-md-3"><input name="value" class="form-control" value="{{ $stat->value }}" required></div>
                            <div class="col-md-5"><input name="label" class="form-control" value="{{ $stat->label }}" required></div>
                            <div class="col-md-2"><input name="sort_order" type="number" class="form-control" value="{{ $stat->sort_order }}"></div>
                            <div class="col-md-1"><input type="checkbox" name="is_active" class="form-check-input" value="1" @checked($stat->is_active)></div>
                            <div class="col-md-1"><button class="btn btn-label-primary w-100" title="Simpan"><i class="bx bx-save"></i></button></div>
                        </form>
                        <form method="POST" action="{{ route('personal-brand.stats.destroy', $stat) }}" class="mb-3">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-label-danger" onclick="return confirm('Hapus statistik ini?')"><i class="bx bx-trash me-1"></i>Hapus</button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-xl-6">
            <div class="card h-100">
                {!! $sectionCard('Social Links', 'Link sosial di footer.') !!}
                <div class="card-body">
                    <form method="POST" action="{{ route('personal-brand.social-links.store') }}" class="row g-2 mb-4">
                        @csrf
                        <div class="col-md-4"><input name="platform" class="form-control" placeholder="LinkedIn" required></div>
                        <div class="col-md-5"><input name="url" class="form-control" placeholder="https://..." required></div>
                        <div class="col-md-2"><input name="sort_order" type="number" class="form-control" placeholder="Urut"></div>
                        <div class="col-md-1"><button class="btn btn-primary w-100"><i class="bx bx-plus"></i></button></div>
                    </form>
                    @foreach($profile->socialLinks as $socialLink)
                        <form method="POST" action="{{ route('personal-brand.social-links.update', $socialLink) }}" class="row g-2 align-items-center mb-2">
                            @csrf
                            @method('PUT')
                            <div class="col-md-4"><input name="platform" class="form-control" value="{{ $socialLink->platform }}" required></div>
                            <div class="col-md-4"><input name="url" class="form-control" value="{{ $socialLink->url }}" required></div>
                            <div class="col-md-2"><input name="sort_order" type="number" class="form-control" value="{{ $socialLink->sort_order }}"></div>
                            <div class="col-md-1"><input type="checkbox" name="is_active" class="form-check-input" value="1" @checked($socialLink->is_active)></div>
                            <div class="col-md-1"><button class="btn btn-label-primary w-100"><i class="bx bx-save"></i></button></div>
                        </form>
                        <form method="POST" action="{{ route('personal-brand.social-links.destroy', $socialLink) }}" class="mb-3">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-label-danger" onclick="return confirm('Hapus social link ini?')"><i class="bx bx-trash me-1"></i>Hapus</button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card">
        {!! $sectionCard('Keahlian', 'Kartu skill atau layanan utama di section keahlian.') !!}
                <div class="card-body">
                    <form method="POST" action="{{ route('personal-brand.services.store') }}" class="row g-2 mb-4">
                        @csrf
                        <div class="col-md-2"><input name="icon_key" class="form-control" placeholder="shield/content/website"></div>
                        <div class="col-md-3"><input name="title" class="form-control" placeholder="Judul keahlian" required></div>
                        <div class="col-md-5"><input name="description" class="form-control" placeholder="Deskripsi"></div>
                        <div class="col-md-1"><input name="sort_order" type="number" class="form-control" placeholder="Urut"></div>
                        <div class="col-md-1"><button class="btn btn-primary w-100"><i class="bx bx-plus"></i></button></div>
                    </form>
                    @foreach($profile->services as $service)
                        <form method="POST" action="{{ route('personal-brand.services.update', $service) }}" class="row g-2 align-items-center mb-2">
                            @csrf
                            @method('PUT')
                            <div class="col-md-2"><input name="icon_key" class="form-control" value="{{ $service->icon_key }}"></div>
                            <div class="col-md-3"><input name="title" class="form-control" value="{{ $service->title }}" required></div>
                            <div class="col-md-5"><input name="description" class="form-control" value="{{ $service->description }}"></div>
                            <div class="col-md-1"><input name="sort_order" type="number" class="form-control" value="{{ $service->sort_order }}"></div>
                            <div class="col-md-1 d-flex gap-2"><input type="checkbox" name="is_active" class="form-check-input mt-2" value="1" @checked($service->is_active)><button class="btn btn-label-primary"><i class="bx bx-save"></i></button></div>
                        </form>
                        <form method="POST" action="{{ route('personal-brand.services.destroy', $service) }}" class="mb-3">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-label-danger" onclick="return confirm('Hapus layanan ini?')"><i class="bx bx-trash me-1"></i>Hapus</button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card">
                {!! $sectionCard('Project Pilihan', 'Project atau portofolio di halaman publik.') !!}
                <div class="card-body">
                    <form method="POST" action="{{ route('personal-brand.projects.store') }}" class="row g-2 mb-4">
                        @csrf
                        <div class="col-md-3"><input name="title" class="form-control" placeholder="Judul karya" required></div>
                        <div class="col-md-4"><input name="description" class="form-control" placeholder="Deskripsi"></div>
                        <div class="col-md-2"><input name="result_label" class="form-control" placeholder="Hasil"></div>
                        <div class="col-md-2"><input name="tags" class="form-control" placeholder="Website, CMS"></div>
                        <div class="col-md-1"><button class="btn btn-primary w-100"><i class="bx bx-plus"></i></button></div>
                    </form>
                    @foreach($profile->projects as $project)
                        <form method="POST" action="{{ route('personal-brand.projects.update', $project) }}" class="row g-2 align-items-center mb-2">
                            @csrf
                            @method('PUT')
                            <div class="col-md-3"><input name="title" class="form-control" value="{{ $project->title }}" required></div>
                            <div class="col-md-3"><input name="description" class="form-control" value="{{ $project->description }}"></div>
                            <div class="col-md-2"><input name="result_label" class="form-control" value="{{ $project->result_label }}"></div>
                            <div class="col-md-2"><input name="tags" class="form-control" value="{{ implode(', ', $project->tags ?? []) }}"></div>
                            <div class="col-md-1"><input name="sort_order" type="number" class="form-control" value="{{ $project->sort_order }}"></div>
                            <div class="col-md-1 d-flex gap-2"><input type="checkbox" name="is_active" class="form-check-input mt-2" value="1" @checked($project->is_active)><button class="btn btn-label-primary"><i class="bx bx-save"></i></button></div>
                        </form>
                        <form method="POST" action="{{ route('personal-brand.projects.destroy', $project) }}" class="mb-3">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-label-danger" onclick="return confirm('Hapus karya ini?')"><i class="bx bx-trash me-1"></i>Hapus</button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card">
                {!! $sectionCard('Pengalaman', 'Timeline pengalaman, posisi, project, atau milestone.') !!}
                <div class="card-body">
                    <form method="POST" action="{{ route('personal-brand.process-steps.store') }}" class="row g-2 mb-4">
                        @csrf
                        <div class="col-md-1"><input name="step_number" class="form-control" placeholder="01" required></div>
                        <div class="col-md-3"><input name="title" class="form-control" placeholder="Judul" required></div>
                        <div class="col-md-6"><input name="description" class="form-control" placeholder="Deskripsi"></div>
                        <div class="col-md-1"><input name="sort_order" type="number" class="form-control" placeholder="Urut"></div>
                        <div class="col-md-1"><button class="btn btn-primary w-100"><i class="bx bx-plus"></i></button></div>
                    </form>
                    @foreach($profile->processSteps as $step)
                        <form method="POST" action="{{ route('personal-brand.process-steps.update', $step) }}" class="row g-2 align-items-center mb-2">
                            @csrf
                            @method('PUT')
                            <div class="col-md-1"><input name="step_number" class="form-control" value="{{ $step->step_number }}" required></div>
                            <div class="col-md-3"><input name="title" class="form-control" value="{{ $step->title }}" required></div>
                            <div class="col-md-6"><input name="description" class="form-control" value="{{ $step->description }}"></div>
                            <div class="col-md-1"><input name="sort_order" type="number" class="form-control" value="{{ $step->sort_order }}"></div>
                            <div class="col-md-1 d-flex gap-2"><input type="checkbox" name="is_active" class="form-check-input mt-2" value="1" @checked($step->is_active)><button class="btn btn-label-primary"><i class="bx bx-save"></i></button></div>
                        </form>
                        <form method="POST" action="{{ route('personal-brand.process-steps.destroy', $step) }}" class="mb-3">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-label-danger" onclick="return confirm('Hapus proses ini?')"><i class="bx bx-trash me-1"></i>Hapus</button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-xl-12">
            <div class="card">
                {!! $sectionCard('Testimoni', 'Quote dan gambar di section testimoni.') !!}
                <div class="card-body">
                    <form method="POST" action="{{ route('personal-brand.testimonials.store') }}" class="row g-2 mb-4">
                        @csrf
                        <div class="col-md-5"><input name="quote" class="form-control" placeholder="Quote" required></div>
                        <div class="col-md-4"><input name="description" class="form-control" placeholder="Deskripsi"></div>
                        <div class="col-md-2"><input name="image_path" class="form-control" placeholder="Path gambar"></div>
                        <div class="col-md-1"><button class="btn btn-primary w-100"><i class="bx bx-plus"></i></button></div>
                    </form>
                    @foreach($profile->testimonials as $testimonial)
                        <form method="POST" action="{{ route('personal-brand.testimonials.update', $testimonial) }}" class="row g-2 align-items-center mb-2">
                            @csrf
                            @method('PUT')
                            <div class="col-md-4"><input name="quote" class="form-control" value="{{ $testimonial->quote }}" required></div>
                            <div class="col-md-3"><input name="description" class="form-control" value="{{ $testimonial->description }}"></div>
                            <div class="col-md-2"><input name="person_name" class="form-control" value="{{ $testimonial->person_name }}" placeholder="Nama"></div>
                            <div class="col-md-2"><input name="image_path" class="form-control" value="{{ $testimonial->image_path }}"></div>
                            <div class="col-md-1 d-flex gap-2"><input type="checkbox" name="is_active" class="form-check-input mt-2" value="1" @checked($testimonial->is_active)><button class="btn btn-label-primary"><i class="bx bx-save"></i></button></div>
                        </form>
                        <form method="POST" action="{{ route('personal-brand.testimonials.destroy', $testimonial) }}" class="mb-3">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-label-danger" onclick="return confirm('Hapus testimoni ini?')"><i class="bx bx-trash me-1"></i>Hapus</button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
