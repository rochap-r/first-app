<div class="space-y-6">
    <div class="px-4 sm:px-6 lg:px-8">
        <div class="sm:flex sm:items-center">
            <div class="sm:flex-auto">
                <h1 class="text-2xl font-semibold text-gray-900 dark:text-white">Modifier le rôle</h1>
                <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                    Modifiez les informations du rôle et ajustez ses permissions d'accès.
                </p>
            </div>
            <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
                <x-filament::button type="button" color="gray" icon="heroicon-o-arrow-uturn-left" 
                    tag="a" href="{{ route('roles.index') }}" class="inline-flex items-center">
                    Retour à la liste
                </x-filament::button>
            </div>
        </div>

        <div class="mt-8 bg-white dark:bg-gray-800 shadow overflow-hidden sm:rounded-lg">
            <form wire:submit.prevent="save" class="divide-y divide-gray-200 dark:divide-gray-700">
                <div class="px-4 py-5 sm:p-6">
                    {{ $this->form }}
                </div>
                
                <div class="px-4 py-4 sm:px-6 bg-gray-50 dark:bg-gray-700/50 flex justify-end space-x-3">
                    <x-filament::button type="button" color="gray" wire:click="$dispatch('cancel')" 
                        class="inline-flex items-center">
                        Annuler
                    </x-filament::button>
                    
                    <x-filament::button type="submit" class="inline-flex items-center">
                        <svg class="-ml-1 mr-2 h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                        </svg>
                        Enregistrer les modifications
                    </x-filament::button>
                </div>
            </form>
        </div>
    </div>

    <x-filament-actions::modals />
</div>

@push('scripts')
    <script>
        document.addEventListener('livewire:initialized', () => {
            @this.on('role-updated', (event) => {
                const roleName = event[0];
                const permissionCount = event[1];
                
                // Afficher une notification de succès avec support du dark mode
                const isDark = document.documentElement.classList.contains('dark');
                const notification = document.createElement('div');
                notification.className = `fixed top-4 right-4 p-4 rounded-lg shadow-lg ${isDark ? 'bg-gray-800 text-white' : 'bg-white text-gray-900'}`;
                notification.innerHTML = `
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium">Rôle mis à jour avec succès</h3>
                            <p class="mt-1 text-sm">Le rôle "${roleName}" a été mis à jour avec ${permissionCount} permissions.</p>
                        </div>
                    </div>
                `;
                document.body.appendChild(notification);
                
                // Supprimer la notification après 5 secondes
                setTimeout(() => {
                    notification.remove();
                }, 5000);
            });
        });
    </script>
@endpush
