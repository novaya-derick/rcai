<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use App\Models\SiteAsset;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
#[Title('Site settings')]
class Settings extends Component
{
    use WithFileUploads;

    public array $values = [];

    public array $tagLists = [];

    public $logo = null;

    public $favicon = null;

    public ?int $logoMediaId = null;

    public ?int $faviconMediaId = null;

    public bool $saved = false;

    public function boot(): void
    {
        abort_unless(auth()->user()?->can('manage settings'), 403);
    }

    public function updatedLogo(): void
    {
        $this->logoMediaId = null;
    }

    public function updatedFavicon(): void
    {
        $this->faviconMediaId = null;
    }

    #[On('media-selected')]
    public function onMediaSelected(string $target, int $mediaId): void
    {
        if ($target === 'logo') {
            $this->logo = null;
            $this->logoMediaId = $mediaId;
        } elseif ($target === 'favicon') {
            $this->favicon = null;
            $this->faviconMediaId = $mediaId;
        }
    }

    public function mount(): void
    {
        foreach (config('cms.settings') as $group) {
            foreach ($group as $key => $def) {
                if ($def[1] === 'tags') {
                    $this->tagLists[$key] = Setting::tags($key);

                    continue;
                }
                $this->values[$key] = Setting::get($key);
            }
        }
    }

    public function addTag(string $key): void
    {
        abort_unless(array_key_exists($key, $this->tagLists), 404);
        $this->tagLists[$key][] = ['label' => '', 'url' => ''];
    }

    public function removeTag(string $key, int $index): void
    {
        abort_unless(array_key_exists($key, $this->tagLists), 404);
        unset($this->tagLists[$key][$index]);
        $this->tagLists[$key] = array_values($this->tagLists[$key]);
    }

    public function save(): void
    {
        $rules = [];
        foreach (config('cms.settings') as $group) {
            foreach ($group as $key => $def) {
                if ($def[1] === 'tags') {
                    $rules["tagLists.$key.*.label"] = 'nullable|string|max:60';
                    $rules["tagLists.$key.*.url"] = 'nullable|url:http,https|max:500';

                    continue;
                }
                $rules["values.$key"] = match ($def[1]) {
                    'textarea' => 'nullable|string|max:1000',
                    'color' => ['required', 'regex:/^#[0-9a-fA-F]{6}$/'],
                    default => 'nullable|string|max:255',
                };
            }
        }
        $rules['logo'] = 'nullable|image|max:2048';
        $rules['favicon'] = 'nullable|file|mimes:png,ico,webp|max:512';
        $this->validate($rules);

        $assets = SiteAsset::instance();
        if ($this->logo) {
            SiteAsset::addToLibrary($this->logo->getRealPath(), $this->logo->getClientOriginalName());
            $assets->addMedia($this->logo->getRealPath())->usingFileName($this->logo->getClientOriginalName())->toMediaCollection('logo');
        } elseif ($media = SiteAsset::findLibraryMedia($this->logoMediaId)) {
            $media->copy($assets, 'logo');
        }
        if ($this->favicon) {
            SiteAsset::addToLibrary($this->favicon->getRealPath(), $this->favicon->getClientOriginalName());
            $assets->addMedia($this->favicon->getRealPath())->usingFileName($this->favicon->getClientOriginalName())->toMediaCollection('favicon');
        } elseif ($media = SiteAsset::findLibraryMedia($this->faviconMediaId)) {
            $media->copy($assets, 'favicon');
        }
        $this->logo = $this->favicon = null;
        $this->logoMediaId = $this->faviconMediaId = null;

        foreach ($this->values as $key => $value) {
            Setting::put($key, $value);
        }

        foreach ($this->tagLists as $key => $rows) {
            $clean = collect($rows)
                ->map(fn ($r) => ['label' => trim((string) ($r['label'] ?? '')), 'url' => trim((string) ($r['url'] ?? ''))])
                ->filter(fn ($r) => $r['label'] !== '')
                ->values();
            Setting::put($key, $clean->toJson());
            $this->tagLists[$key] = $clean->all();
        }

        $this->saved = true;
    }

    public function resetPalette(): void
    {
        foreach (config('cms.settings')['Color palette'] as $key => $def) {
            $this->values[$key] = $def[2];
        }
    }

    public function removeMedia(string $collection): void
    {
        abort_unless(in_array($collection, ['logo', 'favicon']), 404);
        if ($collection === 'logo') {
            $this->logo = null;
            $this->logoMediaId = null;
        } else {
            $this->favicon = null;
            $this->faviconMediaId = null;
        }
        SiteAsset::instance()->clearMediaCollection($collection);
    }

    public function render()
    {
        return view('livewire.admin.settings', [
            'groups' => config('cms.settings'),
            'pickedLogo' => SiteAsset::findLibraryMedia($this->logoMediaId)?->getUrl(),
            'pickedFavicon' => SiteAsset::findLibraryMedia($this->faviconMediaId)?->getUrl(),
        ]);
    }
}
