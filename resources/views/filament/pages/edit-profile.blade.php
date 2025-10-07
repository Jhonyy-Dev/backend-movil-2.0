<x-filament-panels::page>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="col-span-1">
            <x-filament::section>
                <div class="rounded-xl p-6 text-center ">
                    <div class="flex flex-col items-center">
                        <div class="relative w-32 h-32">
                            @if ($imagen_url instanceof \Livewire\Features\SupportFileUploads\TemporaryUploadedFile)
                                <img src="{{ $imagen_url->temporaryUrl() }}"
                                    class="w-32 h-32 rounded-full object-cover border-4 border-gray-200 shadow">
                            @elseif ($user->imagen_url)
                                <img src="{{ Storage::url($user->imagen_url) }}"
                                    class="w-32 h-32 rounded-full object-cover border-4 border-gray-200 shadow">
                            @else
                                <div
                                    class="w-32 h-32 rounded-full bg-gray-700 flex items-center justify-center text-2xl font-bold text-white">
                                    {{ strtoupper(substr($user->name, 0, 2)) }}
                                </div>
                            @endif
                        
                            <label for="imagen_url"
                                class="absolute bottom-2 right-2 bg-blue-600 text-white p-2 rounded-full cursor-pointer shadow hover:bg-blue-700">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 7h2l2-3h10l2 3h2a2 2 0 012 2v9a2 2 0 01-2 2H3a2 2 0 01-2-2V9a2 2 0 012-2z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 11a3 3 0 100 6 3 3 0 000-6z" />
                                </svg>
                            </label>
                        
                            <input id="imagen_url" type="file" wire:model.live="imagen_url" accept="image/*" class="hidden" />
                        </div>
                        
                        
                    </div>


                    <h2 class="mt-4 text-lg font-bold ">{{ $user->name }}</h2>
                    <p class="text-gray-400">{{ $user->rol }}</p>

                    <div class="mt-6 space-y-3 text-left">
                        <div class="flex items-center gap-2">
                            📧 {{ $user->email }}
                        </div>
                        <div class="flex items-center gap-2">
                            📞 {{ $user->telefono }}
                        </div>
                        <div class="flex items-center gap-2">
                            📍 {{ $user->direccion }}
                        </div>
                    </div>
                </div>
            </x-filament::section>
        </div>

        <div class="col-span-2">
            <x-filament::section>
                <div class="rounded-xl p-6 ">
                    <h3 class="text-lg font-bold mb-6 ">Información Personal</h3>

                    <form wire:submit="save">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="name">Nombre</label>
                                <x-filament::input.wrapper>
                                    <x-filament::input type="text" wire:model.defer="name" />
                                </x-filament::input.wrapper>
                            </div>

                            <div>
                                <label for="telefono">Teléfono</label>
                                <x-filament::input.wrapper>
                                    <x-filament::input type="text" wire:model.defer="telefono" />
                                </x-filament::input.wrapper>
                            </div>

                            <div>
                                <label for="direccion">Dirección</label>
                                <x-filament::input.wrapper>
                                    <x-filament::input type="text" wire:model.defer="direccion" />
                                </x-filament::input.wrapper>
                            </div>

                            <div>
                                <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                                <x-filament::input.wrapper>
                                    <x-filament::input type="date" wire:model.defer="fecha_nacimiento" />
                                </x-filament::input.wrapper>
                            </div>
                        </div>

                        <div class="mt-4 flex justify-end">
                            <x-filament::button type="submit" icon="heroicon-o-check-circle">
                                Guardar Cambios
                            </x-filament::button>
                        </div>
                    </form>
                </div>
            </x-filament::section>
        </div>
    </div>
</x-filament-panels::page>
