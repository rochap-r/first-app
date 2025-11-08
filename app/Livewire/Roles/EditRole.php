<?php

namespace App\Livewire\Roles;

use App\Models\Role;
use Livewire\Component;
use App\Models\Permission;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Illuminate\Contracts\View\View;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Section;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Forms\Components\CheckboxList;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;

class EditRole extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public Role $record;
    public ?array $data = [];

    public function mount(Role $role): void
    {
        $this->record = $role;
        $this->form->fill([
            ...$this->record->attributesToArray(),
            'permissions' => $this->record->permissions->pluck('id')->toArray()
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Modification du rôle')
                    ->description('Modifiez les informations du rôle et ajustez les permissions.'),

                Section::make('Informations du Rôle')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom du Rôle')
                            ->required()
                            ->unique(ignorable: $this->record)
                            ->maxLength(255),

                        TextInput::make('guard_name')
                            ->label('Guard')
                            ->default('web')
                            ->required()
                            ->disabled(),
                    ]),

                Section::make('Permissions')
                    ->schema([
                        CheckboxList::make('permissions')
                            ->label('Sélectionner les permissions')
                            ->options(function () {
                                return Permission::all()->pluck('name', 'id')->toArray();
                            })
                            ->columns(2)
                            ->gridDirection('row')
                            ->bulkToggleable(),
                    ]),
            ])
            ->statePath('data')
            ->model($this->record);
    }

    public function save(): void
    {
        $data = $this->form->getState();
        
        $permissions = $data['permissions'] ?? [];
        unset($data['permissions']);

        $this->record->update($data);
        $this->record->syncPermissions($permissions);

        Notification::make()
            ->title('Rôle mis à jour avec succès')
            ->body("Le rôle '{$this->record->name}' a été mis à jour avec " . count($permissions) . " permissions.")
            ->success()
            ->send();

        $this->redirect(route('roles.index'), navigate: true);
    }

    public function cancelAction(): \Filament\Actions\Action
    {
        return Action::make('cancel')
            ->label('Annuler')
            ->url(route('roles.index'), shouldOpenInNewTab: false);
    }

    public function render(): View
    {
        return view('livewire.roles.edit-role');
    }
}
