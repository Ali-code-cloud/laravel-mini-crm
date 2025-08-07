<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Project') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <a href="{{route('projects.create')}}" class="underline">Add New Project</a>
                    @session('success')
                        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
                            {{ session('success') }}
                        </div>
                    @endsession
                    <table class="min-w-full divide-y divide-gray-200 mt-4 border">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                    name="contact_name">
                                    Title
                                </th>
                                
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Assigned To
                                </th>

                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Client
                                </th>

                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Deadline 
                                </th>

                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status 
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($projects as $project)
                                <tr>
                                    <td class="px-2 py-4 whitespace-nowrap">{{ $project->title }}</td>
                                    <td class="px-2 py-4 whitespace-nowrap">{{ $project->user->first_name }} {{ $project->user->last_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $project->client->company_name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $project->deadline_at }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $project->status }}</td>

                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('projects.edit', $project) }}"
                                            class="text-blue-600 hover:text-blue-900">Edit
                                        </a>
                                        @can(\App\Enum\PermissionEnum::DELETE_PROJECTS->value)
                                        |
                                        <form action="{{route('projects.destroy', $project)}}"
                                            onclick="return confirm('Are you sure?')" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    {{ $projects->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>