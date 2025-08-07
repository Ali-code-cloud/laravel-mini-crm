<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Clients') }}
        </h2>
    </x-slot>




    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <a href="{{route('clients.create')}}" class="underline">Add New Client</a>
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

                                    Contact Name
                                </th>
                                <div>
                                    @error('contact_name')
                                        <span class="text-red-500 text-xs">{{ $message }}</span>
                                    @enderror
                                </div>
                                
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Contact Email
                                </th>

                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Contact Phone
                                </th>

                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Company Name
                                </th>

                                {{-- <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Company Address
                                </th>

                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Company City
                                </th>

                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Company Zip Code
                                </th>

                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Company VAT Number
                                </th> --}}
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($clients as $client)
                                <tr>
                                    <td class="px-2 py-4 whitespace-nowrap">{{ $client->contact_name }}</td>
                                    <td class="px-2 py-4 whitespace-nowrap">{{ $client->contact_email }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $client->contact_phone_number }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $client->company_name }}</td>
                                    {{-- <td class="px-6 py-4 whitespace-nowrap">{{ $client->company_address }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $client->company_city }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $client->company_zip }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ $client->company_vat }}</td> --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <a href="{{ route('clients.edit', $client) }}"
                                            class="text-blue-600 hover:text-blue-900">Edit
                                        </a>
                                        @can(\App\Enum\PermissionEnum::DELETE_CLIENTS->value)
                                        |
                                        <form action="{{route('clients.destroy', $client)}}"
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

                    {{ $clients->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>