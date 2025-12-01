@extends('layouts.dashboard')

@section('title', 'Open New Account')

@section('dashboard-content')
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <form action="{{ route('accounts.store') }}" method="POST">
            @csrf
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label for="user_id" class="block text-sm font-medium text-gray-700">Customer</label>
                    <select name="user_id" id="user_id"
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md border select2">
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                        @endforeach
                    </select>
                    @error('user_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="deposito_type_id" class="block text-sm font-medium text-gray-700">Deposito Type</label>
                    <select name="deposito_type_id" id="deposito_type_id"
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md border">
                        @foreach($depositoTypes as $type)
                            <option value="{{ $type->id }}">{{ $type->name }}
                                ({{ number_format($type->yearly_return * 100, 2) }}%)</option>
                        @endforeach
                    </select>
                    @error('deposito_type_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="balance" class="block text-sm font-medium text-gray-700">Starting Balance (Rp)</label>
                    <input type="number" step="0.01" name="balance" id="balance" value="{{ old('balance') }}" required
                        class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500 sm:text-sm border p-2">
                    @error('balance') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('accounts.index') }}"
                        class="bg-gray-200 py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 mr-2">Cancel</a>
                    <button type="submit"
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Open Account
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection