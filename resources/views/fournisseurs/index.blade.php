<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gestion des Fournisseurs
            </h2>

            <a href="{{ route('fournisseurs.create') }}"
               class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                + Nouveau fournisseur
            </a>
        </div>
    </x-slot>

    <div class="py-6">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white shadow-lg rounded-xl overflow-hidden">

                <div class="p-6 border-b">
                    <h3 class="text-lg font-semibold text-gray-700">
                        Liste des fournisseurs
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
                                    Nom du fournisseur
                                </th>

                                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody class="bg-white divide-y divide-gray-200">

                        @foreach($fournisseurs as $f)

                        <tr class="hover:bg-gray-50 transition">

                            <td class="px-6 py-4 text-sm text-gray-700">
                                #{{ $f->id }}
                            </td>

                            <td class="px-6 py-4 font-medium text-gray-900">
                                {{ $f->nom }}
                            </td>

                            <td class="px-6 py-4 text-center space-x-2">

                                <a href="{{ route('fournisseurs.edit',$f->id) }}"
                                   class="px-3 py-1 text-sm bg-yellow-400 text-white rounded hover:bg-yellow-500">
                                    Modifier
                                </a>

                                <form action="{{ route('fournisseurs.destroy',$f->id) }}"
                                      method="POST"
                                      class="inline">
                                    @csrf
                                    @method('DELETE')

                                    <button
                                      onclick="return confirm('Supprimer ce fournisseur ?')"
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