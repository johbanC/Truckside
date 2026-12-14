<?php

namespace App\Filament\Cms\Resources;

use App\Filament\Cms\Resources\LeadResource\Pages;
use App\Models\Lead;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LeadResource extends Resource
{
    protected static ?string $model = Lead::class;

    protected static ?string $navigationIcon = 'heroicon-o-inbox-arrow-down';

    protected static ?int $navigationSort = 1;

    public static function getModelLabel(): string
    {
        return __('cms.lead');
    }

    public static function getPluralModelLabel(): string
    {
        return __('cms.leads');
    }

    public static function getNavigationBadge(): ?string
    {
        $new = Lead::where('status', 'new')->count();

        return $new ?: null;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make(__('cms.contact'))->columns(2)->schema([
                Forms\Components\TextInput::make('name')->label(__('cms.name'))->disabled(),
                Forms\Components\TextInput::make('company')->label(__('cms.company'))->disabled(),
                Forms\Components\TextInput::make('email')->label('Email')->disabled(),
                Forms\Components\TextInput::make('phone')->label(__('cms.phone'))->disabled(),
                Forms\Components\TextInput::make('state')->label(__('cms.state'))->disabled(),
                Forms\Components\TextInput::make('type')->label(__('cms.type'))->disabled(),
            ]),
            Forms\Components\Section::make(__('cms.follow_up'))->columns(2)->schema([
                Forms\Components\Select::make('status')->label(__('cms.status'))->required()
                    ->options(fn () => collect(Lead::STATUSES)->mapWithKeys(fn ($s) => [$s => __('cms.status_'.$s)])->all()),
                Forms\Components\Placeholder::make('conversion')->label(__('cms.quote'))
                    ->content(fn (?Lead $record) => $record?->application_id ? __('cms.converted_note') : '—'),
                Forms\Components\Textarea::make('notes')->label(__('cms.notes'))->rows(3)->columnSpanFull(),
            ]),
            Forms\Components\Section::make(__('cms.answers'))->collapsible()->schema([
                Forms\Components\KeyValue::make('details')->label('')->disabled()
                    ->addable(false)->deletable(false)->editableKeys(false)->editableValues(false),
                Forms\Components\Placeholder::make('crm_sync')->label(__('cms.ghl'))
                    ->content(fn (?Lead $record) => $record?->ghl_sent_at
                        ? __('cms.ghl_sent', ['at' => $record->ghl_sent_at->format('M j, H:i')])
                        : ($record?->ghl_error ?: __('cms.ghl_none'))),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->label(__('cms.received'))->dateTime('M j, H:i')->sortable(),
                Tables\Columns\TextColumn::make('kind')->label(__('cms.form'))->badge()
                    ->formatStateUsing(fn ($state) => $state === 'quote' ? __('cms.kind_quote') : __('cms.kind_consult')),
                Tables\Columns\TextColumn::make('name')->label(__('cms.name'))->searchable()->description(fn (Lead $r) => $r->company),
                Tables\Columns\TextColumn::make('phone')->label(__('cms.phone'))->searchable(),
                Tables\Columns\TextColumn::make('email')->label('Email')->searchable(),
                Tables\Columns\TextColumn::make('type')->label(__('cms.type'))->toggleable(),
                Tables\Columns\TextColumn::make('status')->label(__('cms.status'))->badge()
                    ->formatStateUsing(fn ($state) => __('cms.status_'.$state))
                    ->color(fn ($state) => match ($state) {
                        'new' => 'warning', 'contacted' => 'info', 'converted' => 'success', default => 'gray',
                    }),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')->label(__('cms.status'))
                    ->options(fn () => collect(Lead::STATUSES)->mapWithKeys(fn ($s) => [$s => __('cms.status_'.$s)])->all()),
                Tables\Filters\SelectFilter::make('kind')->label(__('cms.form'))
                    ->options(['quote' => __('cms.kind_quote'), 'consult' => __('cms.kind_consult')]),
            ])
            ->actions([Tables\Actions\EditAction::make()->label(__('cms.open'))])
            ->recordUrl(fn (Lead $record) => static::getUrl('edit', ['record' => $record]));
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLeads::route('/'),
            'edit' => Pages\EditLead::route('/{record}/edit'),
        ];
    }
}
