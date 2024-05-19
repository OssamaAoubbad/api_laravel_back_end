<x-app-layout>
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Event Management') }}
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
                    Liste des Événements
                </div>
                <div class="flex justify-between items-center mb-6 mt-4">
                    
                    
                    <a href="{{ route('event.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded no-underline">
                        Ajouter un événement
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
                        // Sélectionnez l'élément conteneur des alertes
                        var alertsContainer = document.getElementById('alertsContainer');
                        
                        // Vérifiez si l'élément conteneur existe avant de lancer la temporisation
                        if (alertsContainer) {
                            // Masquez l'élément conteneur après 20 secondes (20000 millisecondes)
                            setTimeout(function() {
                                alertsContainer.style.display = 'none';
                            }, 20000); // 20 secondes
                        }
                    </script>
                    
                    <form  class="relative">
                        <input type="text" name="query" placeholder="Rechercher..." class="border-2 border-gray-300 bg-white h-10 px-5 pr-16 rounded-lg text-sm focus:outline-none">
                        <button type="submit" class="absolute right-0 top-0 mt-3 mr-4">
                            <svg class="text-gray-600 h-4 w-4 fill-current" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24">
                                <!-- SVG content -->
                            </svg>
                        </button>
                    </form>
                </div>
                <div class="mt-6 overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Title
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Description
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Conseiller
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Étudiants
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Date
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Location
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($events as $event)
                            <tr class="event-row">
                                <td class="px-6 py-4 whitespace-nowrap event-title">
                                    <div class="text-sm text-gray-900 event-description" >{{ $event->title }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ Str::limit($event->description, 50) }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#eventConseillersModal-{{ $event->id }}">
                                            View Advisors ({{ $event->users->where('type', 'conseiller')->count() }})
                                        </button>
                                    </div>
                                </td>
                                
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        <button class="btn btn-info" data-bs-toggle="modal" data-bs-target="#eventUsersModal-{{ $event->id }}">
                                            View Students ({{ $event->users->where('type', 'etudiant')->count() }})
                                        </button>
                                    </div>
                                </td>
                                
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $event->start_date }} to {{ $event->end_date }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $event->location }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="javascript:void(0);" class="text-indigo-600 hover:text-indigo-900 mr-3 no-underline" data-bs-toggle="modal" data-bs-target="#editEventModal" data-event="{{ json_encode($event) }} ">Modifier</a>
                                    <form action="{{ route('event.destroy', $event->id) }}" method="POST" class="inline" >
                                        @csrf <!-- Protège contre les attaques CSRF -->
                                        @method('DELETE') <!-- Utilise la méthode DELETE pour la suppression -->
                                    
                                        <!-- Bouton de suppression avec confirmation -->
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this event?')">Delete</button>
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
<div class="modal fade" id="editEventModal" tabindex="-1" aria-labelledby="editEventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editEventModalLabel">Edit Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="editEventForm" action="{{ route('event.update', 'EVENT_ID') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" class="form-control" id="title" name="title" required>
                    </div>
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="start_date" class="form-label">Start Date</label>
                        <input type="date" class="form-control" id="start_date" name="start_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="end_date" class="form-label">End Date</label>
                        <input type="date" class="form-control" id="end_date" name="end_date" required>
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label">Location</label>
                        <input type="text" class="form-control" id="location" name="location" required>
                    </div>
                  
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('[data-bs-target="#editEventModal"]').forEach(button => {
        button.addEventListener('click', function() {
            const eventData = JSON.parse(this.getAttribute('data-event'));
            const form = document.getElementById('editEventForm');
            form.action = form.action.replace('EVENT_ID', eventData.id);

            // Populate all form fields with event data
            document.getElementById('title').value = eventData.title;
            document.getElementById('description').value = eventData.description;
            document.getElementById('start_date').value = eventData.start_date;
            document.getElementById('end_date').value = eventData.end_date;
            document.getElementById('location').value = eventData.location;

          
        });
    });

    function populateSelect(select, data, isMultiple) {
        select.innerHTML = ''; // Clear existing options
        data.forEach(item => {
            let option = new Option(item.name, item.id, false, item.selected);
            select.appendChild(option);
        });
    }
</script>
@foreach ($events as $event)
    <div class="modal fade" id="eventUsersModal-{{ $event->id }}" tabindex="-1" aria-labelledby="eventUsersModalLabel-{{ $event->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="eventUsersModalLabel-{{ $event->id }}">Students in {{ $event->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="list-group">
                        @foreach ($event->users as $user)
                            @if ($user->type === 'etudiant') <!-- Adjust as needed if 'type' is no longer used -->
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $user->name }}
                                    <form action="{{ route('events.remove', ['eventId' => $event->id, 'userId' => $user->id]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to remove this student?');">Remove</button>
                                    </form>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach

@foreach ($events as $event)
    <div class="modal fade" id="eventConseillersModal-{{ $event->id }}" tabindex="-1" aria-labelledby="eventConseillersModalLabel-{{ $event->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="eventConseillersModalLabel-{{ $event->id }}">Advisors in {{ $event->name }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="list-group">
                        @foreach ($event->users as $user)
                            @if ($user->type === 'conseiller')
                                <div class="list-group-item d-flex justify-content-between align-items-center">
                                    {{ $user->name }}
                                    <form action="{{ route('events.remove', ['eventId' => $event->id, 'userId' => $user->id]) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to remove this student?');">Remove</button>
                                    </form>
                                </div>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endforeach
<script>
    // Fonction pour mettre à jour la liste des événements en fonction de la recherche
    function updateEventList() {
        // Récupérer le terme de recherche saisi par l'utilisateur
        const query = document.querySelector('input[name="query"]').value.toLowerCase();

        // Sélectionner tous les éléments de ligne de la table d'événements
        const eventRows = document.querySelectorAll('.event-row');

        // Parcourir chaque ligne d'événement et afficher ou masquer en fonction de la recherche
        eventRows.forEach(row => {
            const title = row.querySelector('.event-title').textContent.toLowerCase();
            const description = row.querySelector('.event-description').textContent.toLowerCase();

            // Vérifier si le titre ou la description de l'événement contient le terme de recherche
            if (title.includes(query) || description.includes(query)) {
                row.style.display = 'table-row'; // Afficher la ligne de l'événement
            } else {
                row.style.display = 'none'; // Masquer la ligne de l'événement
            }
        });
    }

    // Ajouter un écouteur d'événement pour détecter les changements dans le champ de recherche
    document.querySelector('input[name="query"]').addEventListener('input', updateEventList);
</script>
