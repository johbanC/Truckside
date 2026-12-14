<?php

namespace App\Filament\Cms\Pages;

use App\Models\PageText;
use App\Support\SiteText;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

/** Edita los textos de cada pagina del sitio, en ingles y en espanol. */
class PageTextsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-language';

    protected static ?int $navigationSort = 3;

    protected static string $view = 'filament.cms.page-texts';

    protected static ?string $slug = 'texts';

    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('cms.texts');
    }

    public function getTitle(): string
    {
        return __('cms.texts');
    }

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    /** Paginas editables: grupo => etiqueta. */
    public static function groupLabels(): array
    {
        $labels = [
            'seo' => __('cms.group_seo'),
            'layout' => __('cms.group_layout'),
            'home' => __('cms.group_home'),
            'about' => __('cms.group_about'),
            'services' => __('cms.group_services'),
            'truck-services' => __('cms.group_truck_services'),
            'help' => __('cms.group_help'),
            'get-quote' => __('cms.group_get_quote'),
            'privacy' => __('cms.group_privacy'),
            'terms' => __('cms.group_terms'),
            'footer' => __('cms.group_footer'),
        ];

        return array_intersect_key($labels, SiteText::groups());
    }

    public function mount(): void
    {
        $this->loadGroup('home');
    }

    public function loadGroup(?string $group): void
    {
        $group = array_key_exists((string) $group, static::groupLabels()) ? $group : 'home';
        $state = ['group' => $group];

        foreach (SiteText::groups()[$group] as $i => $key) {
            foreach (SiteText::LOCALES as $locale) {
                $state[$locale.'_'.$i] = SiteText::get($key, $locale);
            }
        }

        $this->form->fill($state);
    }

    public function form(Form $form): Form
    {
        return $form->statePath('data')->schema([
            Forms\Components\Select::make('group')->label(__('cms.page'))
                ->options(fn () => static::groupLabels())->native(false)->selectablePlaceholder(false)
                ->live()->afterStateUpdated(fn ($state) => $this->loadGroup($state)),
            Forms\Components\Placeholder::make('help')->hiddenLabel()->content(__('cms.texts_help')),
            Forms\Components\Group::make()
                ->key('fields-'.($this->data['group'] ?? 'home'))
                ->schema(fn () => $this->fields()),
        ]);
    }

    /** @return array<int, Forms\Components\Component> */
    private function fields(): array
    {
        $group = $this->data['group'] ?? 'home';
        $fields = [];

        foreach (SiteText::groups()[$group] ?? [] as $i => $key) {
            $fields[] = Forms\Components\Grid::make(2)->schema([
                Forms\Components\Textarea::make('en_'.$i)->label('English · '.$key)->rows(2)->autosize(),
                Forms\Components\Textarea::make('es_'.$i)->label('Español · '.$key)->rows(2)->autosize(),
            ]);
        }

        return $fields;
    }

    public function save(): void
    {
        $group = $this->data['group'] ?? 'home';
        $changed = 0;

        foreach (SiteText::groups()[$group] ?? [] as $i => $key) {
            foreach (SiteText::LOCALES as $locale) {
                $value = SiteText::sanitize((string) ($this->data[$locale.'_'.$i] ?? ''));
                $base = SiteText::file($locale)[$key] ?? SiteText::file('en')[$key] ?? '';

                // Vacio o igual al texto base: se quita la edicion y vuelve el texto original.
                if ($value === '' || $value === $base) {
                    $changed += PageText::where(['key' => $key, 'locale' => $locale])->delete();

                    continue;
                }

                $row = PageText::updateOrCreate(
                    ['key' => $key, 'locale' => $locale],
                    ['value' => $value, 'updated_by' => auth()->id()],
                );
                $changed += $row->wasRecentlyCreated || $row->wasChanged() ? 1 : 0;
            }
        }

        SiteText::forget();
        $this->loadGroup($group);

        Notification::make()->title(__('cms.saved'))->success()->send();
    }

    protected function getFormActions(): array
    {
        return [Action::make('save')->label(__('cms.save'))->submit('save')];
    }
}
