

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Appointment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 sm:px-20 bg-white border-b border-gray-200">
                    <div class="text-2xl">
                        Liste des appointment
                    </div>
                    <div class="flex justify-between items-center mb-6 mt-4">
                        <!-- Bouton pour ajouter un étudiant -->
                        <a href="" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Ajouter un appointment
                        </a>
                        <!-- Barre de recherche -->
                        <div class="relative">
                            <input type="text" placeholder="Rechercher..." class="border-2 border-gray-300 bg-white h-10 px-5 pr-16 rounded-lg text-sm focus:outline-none">
                            <button type="submit" class="absolute right-0 top-0 mt-3 mr-4">
                                <svg class="text-gray-600 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M10 3.5a6.5 6.5 0 0 0113 0 6.5 6.5 0 0 110 13 6.5 6.5 0 0 1-13 0zm12.138 11.362a8.5 8.5 0 1 00-11.955-11.955 8.5 8.5 0 0 00-.797 11.152l-4.024 4.023a1.25 1.25 0 0 000 1.768 1.25 1.25 0 0 00.884.366H7.5a.5.5 0 0 00-.5.5v1a.5.5 0 0 00.5.5h1a1.25 1.25 0 0 000-2.5h-.48l4.68-4.68a8.495 8.495 0 0 00-.325-10.373l-.658-.658a8.495 8.495 0 0 00-10.372-.325l-.659-.659A8.49 8.49 0 0 00.354 16.5a8.5 8.5 0 0 0012.139 0l.747-.747a1.25 1.25 0 0 00-1.768-1.768l-.746.747zM11.5 13a1.5 1.5 0 1 000-3 1.5 1.5 0 0 000 3z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <!-- Table des conseillers -->
                    <div class="mt-6">
                        <div class="mt-6 overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        ID
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Conseiller
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Etudiant
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        date
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        time
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        status
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                    <!-- Ajoutez d'autres en-têtes de colonnes selon vos besoins -->
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($appointments as $appointment)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{  $appointment->id }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $appointment->conseiller->name}}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900 truncate">{{ $appointment->etudiant->name}}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $appointment->day}},{{ $appointment->date}}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $appointment->time}}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-900">{{ $appointment->status}}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-left text-sm font-medium">
                                        <!-- Boutons d'action -->
                                        <a href="" class="text-indigo-600 hover:text-indigo-900 mr-3">Modifier</a>
                                        <form action="" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm">Supprimer</button>
                                        </form>
                                    </td>
                                    
                                    <!-- Ajoutez d'autres cellules de données selon vos besoins -->
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
