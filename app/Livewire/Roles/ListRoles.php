<?php

namespace App\Livewire\Roles;

use App\Models\Role;
use Livewire\Component;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Native\Laravel\Facades\Alert;
use Filament\Actions\CreateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Contracts\HasTable;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Native\Laravel\Facades\Notification;

class ListRoles extends Component implements HasActions, HasSchemas, HasTable
{
    use InteractsWithActions;
    use InteractsWithTable;
    use InteractsWithSchemas;

    public function table(Table $table): Table
    {
        return $table
            ->query(fn(): Builder => Role::query())
            ->columns([
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('guard_name')
                    ->searchable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Nouveau Rôle')
                    ->url(route('create-role'))
            ])
            ->actions([
                Action::make('delete')
                    ->label('Supprimer')
                    ->action(function (Role $record) {
                        // ✅ Alerte native bloquante
                        $response = Alert::new()
                            ->title('Confirmation de suppression')
                            ->buttons(['Oui', 'Non'])
                            ->show("Es-tu sûr de vouloir supprimer le rôle « {$record->name} » ?");

                        // ✅ 0 = Oui, 1 = Non
                        if ($response === 0) {
                            $record->delete();

                            Notification::new()
                                ->title('Succès')
                                ->message("Le rôle a bien été supprimé.")
                                ->show();
                        } else {
                            Notification::new()
                                ->title('Annulé')
                                ->message("La suppression a été annulée.")
                                ->show();
                        }
                    }),
                EditAction::make()
                    ->label('editer')
                    ->url(fn(Role $record): string => route('edit-role', $record)),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    //
                ]),
            ]);
    }

    public function render()
    {
        return view('livewire.roles.list-roles');
    }
}
