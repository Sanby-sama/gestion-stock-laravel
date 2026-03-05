<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gestion des Approvisionnements
            </h2>

            <a href="{{ route('approvisionnements.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                + Nouvel approvisionnement
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-lg rounded-xl overflow-hidden">

                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-700">
                        Historique des approvisionnements
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">

                        <thead class="bg-gray-50">
                            <tr>

                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">
                                    ID
                                </th>

                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">
                                    Produit
                                </th>

                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">
                                    Fournisseur
                                </th>

                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">
                                    Quantité
                                </th>

                                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase">
                                    Date
                                </th>

                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                    Actions
                                </th>

                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">

                        @foreach($approvisionnements as $a)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 text-sm text-gray-700">
                                #{{ $a->id }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $a->produit->design }}
                            </td>

                            <td class="px-6 py-4 text-gray-700">
                                {{ $a->fournisseur->nom }}
                            </td>

                            <td class="px-6 py-4">

                                <span class="px-3 py-1 text-sm font-semibold text-green-700 bg-green-100 rounded-full">
                                    +{{ $a->qteentree }}
                                </span>

                            </td>

                            <td class="px-6 py-4 text-gray-600 text-sm">
                                {{ $a->created_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-6 py-4 text-center space-x-2">

                                <a href="{{ route('approvisionnements.edit',$a->id) }}"
                                   class="px-3 py-1 text-sm bg-yellow-400 text-white rounded hover:bg-yellow-500">
                                    Modifier
                                </a>

                                <form action="{{ route('approvisionnements.destroy',$a->id) }}"
                                      method="POST"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                      onclick="return confirm('Supprimer cet approvisionnement ?')"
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