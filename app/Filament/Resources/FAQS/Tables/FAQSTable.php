<?php

namespace App\Filament\Resources\FAQS\Tables;

use App\Models\Faq;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FAQSTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('pertanyaan')->label('Pertanyaan')->searchable(['pertanyaan', 'jawaban'])->sortable()->limit(70),
                TextColumn::make('is_published')->label('Status')->badge()
                    ->formatStateUsing(fn (bool $state): string => $state ? 'Published' : 'Draft')
                    ->color(fn (bool $state): string => $state ? 'success' : 'gray'),
                TextColumn::make('sort_order')->label('Urutan Tampil')->sortable(),
                TextColumn::make('updatedBy.name')->label('Diubah Oleh'),
                TextColumn::make('updated_at')->label('Terakhir Diubah')->dateTime()->sortable(),
            ])
            ->filters([
                Filter::make('status')->label('Status')->form([
                    Select::make('status')->label('Status')->options([
                        'all' => 'All',
                        'draft' => 'Draft',
                        'published' => 'Published',
                    ])->default('all')
                        ->selectablePlaceholder(false),
                ])->query(function (Builder $query, array $data): Builder {
                    return match ($data['status'] ?? 'all') {
                        'draft' => $query->where('is_published', false),
                        'published' => $query->where('is_published', true),
                        default => $query,
                    };
                }),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('preview')->label('Preview')
                    ->authorize(fn (Faq $record): bool => auth()->user()?->can('view', $record) ?? false)
                    ->modalContent(fn (Faq $record) => view('filament.resources.faq-preview', ['faq' => $record]))
                    ->modalSubmitAction(false),
                Action::make('publish')->label('Publish')->color('success')
                    ->authorize(fn (Faq $record): bool => auth()->user()?->can('update', $record) ?? false)
                    ->visible(fn (Faq $record): bool => ! $record->is_published)
                    ->action(function (Faq $record): void {
                        $record->update(['is_published' => true]);
                        Notification::make()->title('FAQ berhasil dipublikasikan.')->success()->send();
                    }),
                Action::make('unpublish')->label('Unpublish')
                    ->authorize(fn (Faq $record): bool => auth()->user()?->can('update', $record) ?? false)
                    ->visible(fn (Faq $record): bool => $record->is_published)
                    ->action(function (Faq $record): void {
                        $record->update(['is_published' => false]);
                        Notification::make()->title('FAQ berhasil dinonaktifkan.')->success()->send();
                    }),
                Action::make('delete')->label('Delete')->color('danger')->requiresConfirmation()
                    ->authorize(fn (Faq $record): bool => auth()->user()?->can('forceDelete', $record) ?? false)
                    ->action(function (Faq $record): void {
                        $record->forceDelete();
                        Notification::make()->title('FAQ berhasil dihapus.')->success()->send();
                    }),
            ]);
    }
}
