<?php

namespace App\Filament\Cms\Pages;

use App\Models\SiteSetting;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SiteSettingsPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?int $navigationSort = 2;

    protected static string $view = 'filament.cms.site-settings';

    protected static ?string $slug = 'settings';

    public ?array $data = [];

    public static function getNavigationLabel(): string
    {
        return __('cms.settings');
    }

    public function getTitle(): string
    {
        return __('cms.settings');
    }

    public static function canAccess(): bool
    {
        return (bool) auth()->user()?->isAdmin();
    }

    public function mount(): void
    {
        $this->form->fill(SiteSetting::current()->only(SiteSetting::FIELDS));
    }

    public function form(Form $form): Form
    {
        return $form->statePath('data')->schema([
            Forms\Components\Section::make(__('cms.contact_data'))->description(__('cms.contact_data_help'))->columns(2)->schema([
                Forms\Components\TextInput::make('phone')->label(__('cms.phone'))->tel()->maxLength(40)->placeholder('(754) 555-0147'),
                Forms\Components\TextInput::make('email')->label('Email')->email()->maxLength(190),
                Forms\Components\TextInput::make('whatsapp')->label('WhatsApp')->maxLength(30)->placeholder('17545550147')
                    ->helperText(__('cms.whatsapp_help')),
                Forms\Components\TextInput::make('address')->label(__('cms.address'))->maxLength(190),
            ]),
            Forms\Components\Section::make(__('cms.banner'))->schema([
                Forms\Components\TextInput::make('promo_text')->label(__('cms.promo_text'))->maxLength(140)
                    ->helperText(__('cms.promo_help')),
            ]),
            Forms\Components\Section::make(__('cms.social'))->columns(2)->schema([
                Forms\Components\TextInput::make('facebook_url')->label('Facebook')->url()->maxLength(190),
                Forms\Components\TextInput::make('instagram_url')->label('Instagram')->url()->maxLength(190),
                Forms\Components\TextInput::make('tiktok_url')->label('TikTok')->url()->maxLength(190),
                Forms\Components\TextInput::make('x_url')->label('X')->url()->maxLength(190),
            ]),
            Forms\Components\Section::make(__('cms.integrations'))->schema([
                Forms\Components\TextInput::make('ghl_webhook_url')->label(__('cms.ghl_webhook'))->url()->maxLength(500)
                    ->rule('starts_with:https://')
                    ->helperText(__('cms.ghl_webhook_help')),
            ]),
        ]);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $row = SiteSetting::query()->first() ?? new SiteSetting;
        $row->fill(collect($data)->map(fn ($v) => filled($v) ? trim($v) : null)->only(SiteSetting::FIELDS)->all())->save();

        Notification::make()->title(__('cms.saved'))->success()->send();
    }

    protected function getFormActions(): array
    {
        return [Action::make('save')->label(__('cms.save'))->submit('save')];
    }
}
