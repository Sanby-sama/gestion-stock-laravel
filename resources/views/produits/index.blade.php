<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gestion des Produits
            </h2>

            <a href="{{ route('produits.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                + Nouveau produit
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-lg rounded-xl overflow-hidden">

                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-700">
                        Liste des produits enregistrés
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    ID
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Désignation
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                    Stock
                                </th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">

                            @foreach($produits as $produit)

                            <tr class="hover:bg-gray-50 transition">

                                <td class="px-6 py-4 text-sm text-gray-700">
                                    #{{ $produit->id }}
                                </td>

                                <td class="px-6 py-4 font-medium text-gray-900">
                                    {{ $produit->design }}
                                </td>

                                <td class="px-6 py-4">
                                    @if($produit->stock <= 5)
                                        <span class="px-3 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">
                                            {{ $produit->stock }} (Faible)
                                        </span>
                                    @elseif($produit->stock <= 20)
                                        <span class="px-3 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded-full">
                                            {{ $produit->stock }} (Moyen)
                                        </span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">
                                            {{ $produit->stock }} (Disponible)
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-center space-x-2">

                                    <a href="{{ route('produits.edit',$produit->id) }}"
                                       class="px-3 py-1 text-sm bg-yellow-400 text-white rounded hover:bg-yellow-500">
                                        Modifier
                                    </a>

                                    <form action="{{ route('produits.destroy',$produit->id) }}"
                                          method="POST"
                                          class="inline">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            onclick="return confirm('Supprimer ce produit ?')"
                                            class="px-3 py-1 text-sm bg-red-500 text-white rounded hover:bg-red-600">
                                            Supprimer
                                        </button>
                                    </form>

                                </td>

                            </tr>

                            @endforeach

                        </tbody>

                    </table>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>