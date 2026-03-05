<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 leading-tight">
            Tableau de bord
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Message de bienvenue -->
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white p-6 rounded-xl shadow mb-8">
                <h3 class="text-2xl font-bold mb-2">
                    Bienvenue dans votre système de gestion de stock
                </h3>
                <p class="text-sm opacity-90">
                    Gérez vos produits, fournisseurs et approvisionnements facilement.
                </p>
            </div>

            <!-- Statistiques -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">

                <!-- Produits -->
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Produits</p>
                            <h3 class="text-3xl font-bold text-gray-800">
                                {{ $produits ?? '0' }}
                            </h3>
                        </div>
                        <div class="text-blue-500 text-4xl">
                            📦
                        </div>
                    </div>
                </div>

                <!-- Fournisseurs -->
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Fournisseurs</p>
                            <h3 class="text-3xl font-bold text-gray-800">
                                {{ $fournisseurs ?? '0' }}
                            </h3>
                        </div>
                        <div class="text-green-500 text-4xl">
                            🏢
                        </div>
                    </div>
                </div>

                <!-- Approvisionnements -->
                <div class="bg-white p-6 rounded-xl shadow hover:shadow-lg transition">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-gray-500 text-sm">Approvisionnements</p>
                            <h3 class="text-3xl font-bold text-gray-800">
                                {{ $approvisionnements ?? '0' }}
                            </h3>
                        </div>
                        <div class="text-purple-500 text-4xl">
                            🚚
                        </div>
                    </div>
                </div>

            </div>

            <!-- Accès rapide -->
            <div class="bg-white p-6 rounded-xl shadow">

                <h3 class="text-lg font-semibold mb-6 text-gray-700">
                    Accès rapide
                </h3>

                <div class="grid md:grid-cols-3 gap-6">

                    <a href="{{ route('produits.index') }}"
                       class="p-5 border rounded-lg hover:bg-blue-50 transition">
                        <h4 class="font-bold text-lg text-blue-600 mb-1">
                            📦 Produits
                        </h4>
                        <p class="text-sm text-gray-500">
                            Gérer les produits du stock
                        </p>
                    </a>

                    <a href="{{ route('fournisseurs.index') }}"
                       class="p-5 border rounded-lg hover:bg-green-50 transition">
                        <h4 class="font-bold text-lg text-green-600 mb-1">
                            🏢 Fournisseurs
                        </h4>
                        <p class="text-sm text-gray-500">
                            Gérer les fournisseurs
                        </p>
                    </a>

                    <a href="{{ route('approvisionnements.index') }}"
                       class="p-5 border rounded-lg hover:bg-purple-50 transition">
                        <h4 class="font-bold text-lg text-purple-600 mb-1">
                            🚚 Approvisionnements
                        </h4>
                        <p class="text-sm text-gray-500">
                            Voir les entrées de stock
                        </p>
                    </a>

                </div>

            </div>

        </div>
    </div>
</x-app-layout>