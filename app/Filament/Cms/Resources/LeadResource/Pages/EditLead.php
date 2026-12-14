<?php

namespace App\Filament\Cms\Resources\LeadResource\Pages;

use App\Filament\Cms\Resources\LeadResource;
use App\Models\Lead;
use App\Services\LeadConverter;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditLead extends EditRecord
{
    protected static string $resource = LeadResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('toQuote')
                ->label(__('cms.to_quote'))
                ->icon('heroicon-o-arrow-right-circle')
                ->color('primary')
                ->visible(fn (Lead $record) => ! $record->application_id && auth()->user()?->canWrite())
                ->requiresConfirmation()
                ->modalHeading(__('cms.to_quote'))
                ->modalDescription(__('cms.to_quote_help'))
                ->action(function (Lead $record) {
                    $application = LeadConverter::toQuote($record, auth()->user());

                    Notification::make()->title(__('cms.converted'))->success()->send();

                    // La plataforma de cotizaciones vive en otro subdominio.
                    return redirect()->to(route('filament.admin.resources.applications.edit', ['record' => $application]));
                }),
            Actions\Action::make('openQuote')
                ->label(__('cms.open_quote'))
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->visible(fn (Lead $record) => (bool) $record->application_id)
                ->url(fn (Lead $record) => route('filament.admin.resources.applications.edit', ['record' => $record->application_id]), shouldOpenInNewTab: true),
        ];
    }
}
