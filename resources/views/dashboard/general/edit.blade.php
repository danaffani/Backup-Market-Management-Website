@extends('dashboard.layouts.app')

@section('content')
    <div class="container mx-auto mt-8">
        <h1 class="text-2xl font-bold mb-6">Edit {{ ucfirst($routePrefix) }}</h1>

        <form action="{{ route($routePrefix . '.update', $datas->id) }}" method="POST" class="bg-white shadow-md rounded-lg p-8">
            @csrf
            @method('PUT')

            @foreach($fields as $field)
                <div class="mb-4">
                    <label for="{{ $field }}" class="block text-gray-700 text-sm font-bold mb-2">{{ ucfirst(str_replace('_', ' ', $field)) }}</label>

                    @if(isset($relatedModels[$field]) && $relatedModels[$field]->count() > 0)
                        <select class="shadow appearance-none border rounded w-full py-2 px-3 text-black leading-tight focus:outline-none focus:shadow-outline" id="{{ $field }}" name="{{ $field }}">
                            @foreach($relatedModels[$field] as $id => $name)
                                <option value="{{ $id }}" {{ $datas->$field == $id ? 'selected' : '' }}>{{ $name }}</option>
                            @endforeach
                        </select>
                    @else
                        <input type="text" class="shadow appearance-none border rounded w-full py-2 px-3 text-black leading-tight focus:outline-none focus:shadow-outline" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $datas->$field) }}">
                    @endif

                    @error($field)
                        <small class="text-red-500">{{ $message }}</small>
                    @enderror
                </div>
            @endforeach

            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                Update
            </button>
        </form>
    </div>
@endsection
