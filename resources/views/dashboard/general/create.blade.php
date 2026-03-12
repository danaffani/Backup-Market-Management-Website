@extends('dashboard.layouts.app')

@section('content')

    <div class="container mx-auto mt-8">
        <h1 class="text-2xl font-bold mb-6">Create {{ ucfirst($modelName) }}</h1>

        <form action="{{ route($routePrefix . '.store') }}" method="POST" class="bg-white shadow-md rounded-lg p-8">
            @csrf

            @foreach($fields as $field)
                <div class="mb-4">
                    <label for="{{ $field }}" class="block text-gray-700 text-sm font-bold mb-2">{{ ucfirst(str_replace('_', ' ', $field)) }}</label>

                    <!-- If foreign key -->
                    @if(isset($relatedModels[$field]) && $relatedModels[$field]->count() > 0) 
                        <select class="shadow appearance-none border rounded w-full py-2 px-3 text-black leading-tight focus:outline-none focus:shadow-outline" id="{{ $field }}" name="{{ $field }}">
                            @foreach($relatedModels[$field] as $id => $name)
                                <option value="{{ $id }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    @elseif(in_array($field, ['tgl_bayar', 'tgl_transaksi']))
                        <!-- Date field -->
                        <input type="date" name="{{ $field }}" id="{{ $field }}" class="block w-full bg-gray-100 text-gray-700 border border-gray-300 rounded-lg py-3 px-4 leading-tight focus:outline-none focus:bg-white focus:border-gray-500">
                    @else
                        <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-black leading-tight focus:outline-none focus:shadow-outline" required id="{{ $field }}" name="{{ $field }}" value="{{ old($field) }}">
                    @endif

                    @error($field)
                        <small class="text-red-500">{{ $message }}</small>
                    @enderror
                </div>
            @endforeach

            <div class="flex items-center justify-between">
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                    Save
                </button>
                <a href="{{ route($routePrefix . '.index') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">
                    Cancel
                </a>
            </div>
        </form>
    </div>
@endsection
