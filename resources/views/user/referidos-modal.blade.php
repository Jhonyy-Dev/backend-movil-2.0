<div class="space-y-6">
    <!-- Datos del Usuario -->
    <div class="bg-gray-800 rounded-xl p-4 text-white flex justify-between items-center">
        <div>
            <p class="text-lg font-semibold">{{ $usuario->name }}</p>
            <p class="text-sm text-gray-300">{{ $usuario->email }}</p>
        </div>
        <div class="text-right">
            <p class="text-sm text-gray-400">Código de Referido</p>
            <span class="px-3 py-1 bg-blue-600 rounded-full font-bold">
                {{ $usuario->codigo_referido }}
            </span>
        </div>
    </div>

    <!-- Listado de Referidos -->
    <div class="bg-gray-900 rounded-xl p-4">
        <h3 class="flex items-center text-blue-500 font-semibold text-lg mb-3">
            Referidos ({{ $referidos->count() }})
        </h3>

        @if($referidos->isEmpty())
            <div class="text-center py-10 text-gray-400">
                <p class="font-semibold">Sin referidos</p>
                <p class="text-sm">Este usuario aún no tiene referidos registrados.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($referidos as $referido)
                    <div class="bg-gray-800 p-3 rounded-lg flex justify-between">
                        <div>
                            <p class="font-semibold text-white">{{ $referido->name }}</p>
                            <p class="text-sm text-gray-400">{{ $referido->email }}</p>
                        </div>
                        <span class="text-xs text-gray-400">{{ $referido->created_at->format('d/m/Y') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
