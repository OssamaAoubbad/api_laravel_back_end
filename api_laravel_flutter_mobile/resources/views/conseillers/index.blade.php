<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Conseillers Management') }}
        </h2>
    </x-slot>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap JS with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="text-2xl">
                        Liste des Conseillers
                    </div>
                    <div class="flex justify-between items-center mb-6 mt-4">
                        <a href="{{ route('conseillers.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Ajouter un conseiller
                        </a>
                        <div id="alertsContainer">
                            @if (session('success'))
                                <div class="alert alert-success" role="alert">
                                    {{ session('success') }}
                                </div>
                            @endif
                        
                            @if ($errors->any())
                                <div class="alert alert-danger">
                                    <ul>
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif
                        </div>
                        
                        <script>
                            var alertsContainer = document.getElementById('alertsContainer');
                            if (alertsContainer) {
                                setTimeout(function() {
                                    alertsContainer.style.display = 'none';
                                }, 20000); // 20 secondes
                            }
                        </script>
                        <div class="relative">
                            <input id="searchInput" type="text" placeholder="Rechercher..." class="border-2 border-gray-300 bg-white h-10 px-5 pr-16 rounded-lg text-sm focus:outline-none">
                            <button type="button" class="absolute right-0 top-0 mt-3 mr-4">
                                <svg class="text-gray-600 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd" d="M10 3.5a6.5 6.5 0 0 0113 0 6.5 6.5 0 0 110 13 6.5 6.5 0 0 1-13 0zm12.138 11.362a8.5 8.5 0 1 00-11.955-11.955 8.5 8.5 0 0 00-.797 11.152l-4.024 4.023a1.25 1.25 0 0 000 1.768 1.25 1.25 0 0 00.884.366H7.5a.5.5 0 0 00-.5.5v1a.5.5 0 0 00.5.5h1a1.25 1.25 0 0 000-2.5h-.48l4.68-4.68a8.495 8.495 0 0 00-.325-10.373l-.658-.658a8.495 8.495 0 0 00-10.372-.325l-.659-.659A8.49 8.49 0 0 00.354 16.5a8.5 8.5 0 0 0012.139 0l.747-.747a1.25 1.25 0 0 00-1.768-1.768l-.746.747zM11.5 13a1.5 1.5 0 1 000-3 1.5 1.5 0 0 000 3z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div class="mt-6 overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200" id="conseillersTable">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Nom
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Bio
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Email
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Status
                                    </th>
                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($conseillers as $conseiller)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap name">{{ $conseiller->name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap bio">{{ Str::limit($conseiller->conseiller->bio_data ?? 'No Bio', 20) }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap email">{{ $conseiller->email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap status">{{ $conseiller->conseiller->status ?? 'No Status' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-left text-sm font-medium">
                                        <a href="javascript:void(0);" class="text-indigo-600 hover:text-indigo-900 mr-3" onclick="openEditModal({{ $conseiller }})">Modifier</a>
                                        <form action="{{ route('conseillers.destroy', $conseiller->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900 text-sm" onclick="return confirm('Voulez-vous vraiment supprimer ce conseiller ?')">Supprimer</button>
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
    </div>
</x-app-layout>

<!-- Modal for Editing Counselor Information -->
<div id="editModal" class="fixed z-10 inset-0 overflow-y-auto hidden">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity" aria-hidden="true">
            <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
        </div>
        <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Modifier les informations du conseiller</h3>
                <form id="editConseillerForm" action="{{ route('conseillers.update', 'COUNSELOR_ID') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="counselorName" class="block text-sm font-medium text-gray-700">Nom</label>
                        <input type="text" id="counselorName" name="name" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>
                    <div class="mb-4">
                        <label for="counselorEmail" class="block text-sm font-medium text-gray-700">Email</label>
                        <input type="email" id="counselorEmail" name="email" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>
                    <div class="mb-4">
                        <label for="counselorPassword" class="block text-sm font-medium text-gray-700">Mot de passe</label>
                        <input type="password" id="counselorPassword" name="password" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>
                    <div class="mb-4">
                        <label for="counselorPasswordConfirmation" class="block text-sm font-medium text-gray-700">Confirmer le mot de passe</label>
                        <input type="password" id="counselorPasswordConfirmation" name="password_confirmation" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md">
                    </div>
                    <div class="mb-4">
                        <label for="counselorBio" class="block text-sm font-medium text-gray-700">Bio</label>
                        <textarea id="counselorBio" name="bio" class="mt-1 focus:ring-indigo-500 focus:border-indigo-500 block w-full shadow-sm sm:text-sm border-gray-300 rounded-md"></textarea>
                    </div>
                </form>
            </div>
            <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                <button type="button" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-indigo-600 text-base font-medium text-white hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:ml-3 sm:w-auto sm:text-sm" onclick="submitForm()">Sauvegarder</button>
                <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" onclick="closeModal()">Annuler</button>
            </div>
        </div>
    </div>
</div>

<script>
    function openEditModal(conseiller) {
        document.getElementById('counselorName').value = conseiller.name;
        document.getElementById('counselorEmail').value = conseiller.email;
        document.getElementById('counselorPassword').value = '';
        document.getElementById('counselorPasswordConfirmation').value = '';
        document.getElementById('counselorBio').value = conseiller.conseiller.bio_data ?? '';
        const form = document.getElementById('editConseillerForm');
        form.action = form.action.replace('COUNSELOR_ID', conseiller.id);
        document.getElementById('editModal').classList.remove('hidden');
    }

    function submitForm() {
        const password = document.getElementById('counselorPassword').value;
        const passwordConfirmation = document.getElementById('counselorPasswordConfirmation').value;

        if (password !== '' && password !== passwordConfirmation) {
            alert('Les mots de passe ne correspondent pas.');
            return;
        }

        document.getElementById('editConseillerForm').submit();
    }

    function closeModal() {
        document.getElementById('editModal').classList.add('hidden');
    }

    document.getElementById('searchInput').addEventListener('input', function() {
        const searchValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('#conseillersTable tbody tr');

        rows.forEach(row => {
            const name = row.querySelector('.name').textContent.toLowerCase();
            const bio = row.querySelector('.bio').textContent.toLowerCase();
            const email = row.querySelector('.email').textContent.toLowerCase();
            const status = row.querySelector('.status').textContent.toLowerCase();

            if (name.includes(searchValue) || bio.includes(searchValue) || email.includes(searchValue) || status.includes(searchValue)) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    });
</script>
