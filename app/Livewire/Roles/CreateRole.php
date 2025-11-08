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


class CreateRole extends Component implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill([
            'guard_name' => 'web'
        ]);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Création d\'un nouveau rôle')
                    ->description('Définissez un nouveau rôle et assignez-lui les permissions appropriées pour votre application.'),

                Section::make('Informations du Rôle')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nom du Rôle')
                            ->required()
                            ->unique(Role::class, 'name')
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
            ->model(Role::class);
    }

    public function create(): void
    {
        $data = $this->form->getState();

        $permissions = $data['permissions'] ?? [];
        unset($data['permissions']);

        $record = Role::create($data);

        if (!empty($permissions)) {
            $record->syncPermissions($permissions);
        }

        $record->save();

        Notification::make()
            ->title('Rôle créé avec succès')
            ->body("Le rôle '{$record->name}' a été créé avec " . count($permissions) . " permissions.")
            ->success()
            ->send();

        $this->redirect(route('roles.index'), navigate: true);
    }

    public function cancelAction(): Action
    {
        return Action::make('cancel')
            ->label('Annuler')
            ->color('gray')
            ->action(fn() => $this->redirect(route('roles.index'), navigate: true));
    }

    public function createAction(): Action
    {
        return Action::make('create')
            ->label('Créer le Rôle')
            ->color('primary')
            ->action('create');
    }

    public function render(): View
    {
        return view('livewire.roles.create-role');
    }
}
