@extends('dashboard.layouts.app')

@section('content')
    <!-- Success and Error Messages -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Success!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
            <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                <svg class="fill-current h-6 w-6 text-green-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.354 5.354a2 2 102.828 2.828l-7.071 7.071a2 2 01-2.828 0l-7.071-7.071a2 2 112.828-2.828l7.071 7.071 7.071-7.071z"/></svg>
            </span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Error!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
            <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                <svg class="fill-current h-6 w-6 text-red-500" role="button" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"><title>Close</title><path d="M14.354 5.354a2 2 102.828 2.828l-7.071 7.071a2 2 01-2.828 0l-7.071-7.071a2 2 112.828-2.828l7.071 7.071 7.071-7.071z"/></svg>
            </span>
        </div>
    @endif
    
    <div class="container mx-auto mt-8">
        <div class="mb-4 flex justify-between items-center">
            <div>
                <a href="{{ route($routePrefix . '.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-800">Add New Row</a>
                <a href="{{ route($routePrefix . '.export') }}" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-800">Export to Excel</a>
                @if ($routePrefix == 'pasar' || $routePrefix == 'tenant') 
                    <a href="{{ route('map') }}" class="bg-indigo-500 text-white px-4 py-2 rounded hover:bg-indigo-800">View Locations</a>
                    <a href="{{ route($routePrefix . '.chart') }}" class="bg-pink-500 text-white px-4 py-2 rounded hover:bg-pink-800">View Chart</a>
                @endif
            </div>
            <form action="{{ route($routePrefix . '.index') }}" method="GET" class="flex items-center">
                <input type="text" name="search" placeholder="Search..." value="{{ $search ?? '' }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                <button type="submit" class="ml-2 bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-800">Search</button>
                @if ($search)
                    <a href="{{ route($routePrefix . '.index') }}" class="ml-2 bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-700 text-center">View All</a>
                @endif
            </form> 
        </div>
        <div class="overflow-x-auto bg-white shadow-md rounded-lg">
            <table class="table-auto w-full border-collapse border border-gray-200">
                <thead>
                    <tr class="bg-gray-200">
                        @foreach($headers as $header)
                            <th class="px-4 py-2 border border-gray-200">{{ $header }}</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $row)
                        <tr class="hover:bg-gray-100">
                            @foreach($row as $colIndex => $col)
                                @if ($colIndex + 1 == count($row))
                                    <td class="px-4 py-2 border border-gray-200 flex space-x-2">
                                        <a href="{{ route($routePrefix . '.edit', $row[count($row) - 1]) }}" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-800">Edit</a>
                                        <form action="{{ route($routePrefix . '.destroy', $row[count($row) - 1]) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this item?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-800">Delete</button>
                                        </form>
                                    </td>
                                @else
                                    <td class="px-4 py-2 border border-gray-200">{{ $col }}</td>
                                @endif
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <!-- Import Button -->
    <button type="button" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded" onclick="openModal('importModal')">
        Import from Excel
    </button>

    <!-- Modal -->
    <div id="importModal" class="fixed z-10 inset-0 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:text-left">
                            <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                Import File
                            </h3>
                            <div class="mt-2">
                                <form action="{{ route($routePrefix . '.import') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <div class="mb-4">
                                        <label for="file" class="block text-gray-700 text-sm font-bold mb-2">Choose Excel File</label>
                                        <input type="file" name="file" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <button type="button" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded" onclick="closeModal('importModal')">Close</button>
                                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Import</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tailwind Modal Script -->
    <script>
        function openModal(modalId) {
            document.getElementById(modalId).classList.remove('hidden');
        }

        function closeModal(modalId) {
            document.getElementById(modalId).classList.add('hidden');
        }
    </script>
@endsection
