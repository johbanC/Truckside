<?php

namespace App\Filament\Cms\Pages;

use App\Models\SiteMedia;
use App\Support\SiteMediaSlots;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

/** Cambia las fotos y videos del sitio publico. */
class MediaPage extends Page implements HasForms
{
    use InteractsWithForms;

    public const IMAGE_MAX_KB = 8192;

    public const VIDEO_MAX_KB = 40960;

    protected static ?string $navigationIcon = 'heroicon-o-photo';

    protected static ?int $navigationSort = 4;

    protected static string $view = 'filament.cms.media';

    protected static ?string $slug = 'media';

    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('cms.media');
    }

    public function getTitle(): string
    {
        return __('cms.media');
    }

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public static function field(string $slot): string
    {
        return 'f_'.str_replace('-', '_', $slot);
    }

    public function mount(): void
    {
        $overrides = SiteMedia::overrides();
        $state = [];

        foreach (SiteMediaSlots::all() as $slot => $def) {
            $state[static::field($slot)] = isset($overrides[$slot]) && Storage::disk('public')->exists($overrides[$slot]) ? [$overrides[$slot]] : [];
        }

        $this->form->fill($state);
    }

    public function form(Form $form): Form
    {
        $es = app()->getLocale() === 'es';
        $sections = [Forms\Components\Placeholder::make('help')->hiddenLabel()->content(__('cms.media_help'))];

        foreach (SiteMediaSlots::all() as $slot => [$type, , $labels, $where]) {
            $isVideo = $type === 'video';
            $sections[] = Forms\Components\Section::make($labels[$es ? 1 : 0])
                ->description($where[$es ? 1 : 0])
                ->columns(2)
                ->schema([
                    Forms\Components\Placeholder::make('current_'.$slot)->label(__('cms.current'))
                        ->content(fn () => $this->preview($slot, $isVideo)),
                    Forms\Components\FileUpload::make(static::field($slot))->label(__('cms.replace'))
                        ->disk('public')->directory('site-media')->visibility('public')
                        ->acceptedFileTypes($isVideo ? ['video/mp4', 'video/webm'] : ['image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize($isVideo ? static::VIDEO_MAX_KB : static::IMAGE_MAX_KB)
                        ->helperText($isVideo ? __('cms.video_help') : __('cms.image_help')),
                ]);
        }

        return $form->statePath('data')->schema($sections);
    }

    private function preview(string $slot, bool $isVideo): HtmlString
    {
        $url = e(SiteMedia::url($slot));

        return new HtmlString($isVideo
            ? '<video src="'.$url.'" controls muted preload="metadata" style="max-width:320px;border-radius:8px"></video>'
            : '<img src="'.$url.'" alt="" style="max-width:320px;max-height:180px;border-radius:8px;object-fit:cover">');
    }

    public function save(): void
    {
        $state = $this->form->getState();
        $overrides = SiteMedia::overrides();
        $disk = Storage::disk('public');

        foreach (SiteMediaSlots::all() as $slot => $def) {
            $new = $state[static::field($slot)] ?? null;
            $new = is_array($new) ? (array_values($new)[0] ?? null) : $new;
            $old = $overrides[$slot] ?? null;

            if ($new === $old) {
                continue;
            }

            if ($old) {
                $disk->delete($old);
            }

            if ($new) {
                SiteMedia::updateOrCreate(['slot' => $slot], ['path' => $new, 'updated_by' => auth()->id()]);
            } else {
                SiteMedia::where('slot', $slot)->delete();
            }
        }

        Notification::make()->title(__('cms.saved'))->success()->send();
        $this->mount();
    }

    protected function getFormActions(): array
    {
        return [Action::make('save')->label(__('cms.save'))->submit('save')];
    }
}
