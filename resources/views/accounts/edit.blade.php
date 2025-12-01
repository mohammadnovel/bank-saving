@extends('layouts.dashboard')

@section('title', 'Edit Account')

@section('dashboard-content')
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow p-6">
        <form action="{{ route('accounts.update', $account) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Account Number</label>
                    <div class="mt-1 p-2 bg-gray-100 rounded-md">{{ $account->account_number }}</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Customer</label>
                    <div class="mt-1 p-2 bg-gray-100 rounded-md">{{ $account->user->name }}</div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Current Balance</label>
                    <div class="mt-1 p-2 bg-gray-100 rounded-md">Rp {{ number_format($account->balance, 2) }}</div>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                    <select name="status" id="status"
                        class="mt-1 block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm rounded-md border">
                        <option value="active" {{ $account->status === 'active' ? 'selected' : '' }}>Active</option>
                        <option value="closed" {{ $account->status === 'closed' ? 'selected' : '' }}>Closed</option>
                    </select>
                    @error('status') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex justify-end">
                    <a href="{{ route('accounts.index') }}"
                        class="bg-gray-200 py-2 px-4 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 mr-2">Cancel</a>
                    <button type="submit"
                        class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Update Status
                    </button>
                </div>
            </div>
        </form>
    </div>
@endsection