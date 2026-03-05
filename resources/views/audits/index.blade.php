<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Historique des Actions (Audit)
        </h2>
    </x-slot>

    <div class="max-w-7xl mx-auto bg-white p-6 rounded shadow">

        <!-- TABLE -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-200">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="px-4 py-2 text-left">Action</th>
                        <th class="px-4 py-2 text-left">Date</th>
                        <th class="px-4 py-2 text-left">Fournisseur</th>
                        <th class="px-4 py-2 text-left">Produit</th>
                        <th class="px-4 py-2 text-left">Ancienne Qté</th>
                        <th class="px-4 py-2 text-left">Nouvelle Qté</th>
                        <th class="px-4 py-2 text-left">Utilisateur</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse($audits as $audit)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-2">

                                @if($audit->type_action == 'INSERT')
                                    <span class="px-2 py-1 text-sm font-semibold text-white bg-green-600 rounded">
                                        INSERT
                                    </span>

                                @elseif($audit->type_action == 'UPDATE')
                                    <span class="px-2 py-1 text-sm font-semibold text-black bg-yellow-400 rounded">
                                        UPDATE
                                    </span>

                                @else
                                    <span class="px-2 py-1 text-sm font-semibold text-white bg-red-600 rounded">
                                        DELETE
                                    </span>
                                @endif

                            </td>

                            <td class="px-4 py-2">{{ $audit->date_action }}</td>
                            <td class="px-4 py-2">{{ $audit->nom_fournisseur }}</td>
                            <td class="px-4 py-2">{{ $audit->design_produit }}</td>
                            <td class="px-4 py-2">{{ $audit->qteentree_ancien ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $audit->qteentree_nouv ?? '-' }}</td>
                            <td class="px-4 py-2">{{ $audit->user->name ?? 'Inconnu' }}</td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-gray-500">
                                Aucune action enregistrée
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- STATISTIQUES -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-8">

            <div class="bg-green-100 text-green-800 p-4 rounded text-center shadow">
                <strong>Insertions :</strong>
                <div class="text-2xl font-bold">{{ $nbInsert }}</div>
            </div>

            <div class="bg-yellow-100 text-yellow-800 p-4 rounded text-center shadow">
                <strong>Modifications :</strong>
                <div class="text-2xl font-bold">{{ $nbUpdate }}</div>
            </div>

            <div class="bg-red-100 text-red-800 p-4 rounded text-center shadow">
                <strong>Suppressions :</strong>
                <div class="text-2xl font-bold">{{ $nbDelete }}</div>
            </div>

        </div>

    </div>
</x-app-layout>