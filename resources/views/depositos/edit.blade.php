@extends('layouts.dashboard')

@section('title', 'Edit Deposito Type')

@section('dashboard-content')
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <form action="{{ route('depositos.update', $depositoType->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $depositoType->name) }}" required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm border p-2">
                    @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="yearly_return" class="block text-sm font-medium text-gray-700">Yearly Return (Decimal, e.g.,
                        0.05 for 5%)</label>
                    <input type="number" step="0.0001" name="yearly_return" id="yearly_return"
                        value="{{ old('yearly_return', $depositoType->yearly_return) }}" required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm border p-2">
                    @error('yearly_return') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="min_duration_months" class="block text-sm font-medium text-gray-700">Minimum Duration
                        (Months)</label>
                    <input type="number" name="min_duration_months" id="min_duration_months"
                        value="{{ old('min_duration_months', $depositoType->min_duration_months) }}" required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm border p-2">
                    @error('min_duration_months') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('depositos.index') }}"
                        class="bg-gray-200 py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 mr-2">Cancel</a>
                    <button type="submit"
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Update Type
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection