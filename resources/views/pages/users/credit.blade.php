@extends('layouts.app')

@section('title', 'Add Credit | ' . config('app.name'))

@section('content')

@php
    $authUser = auth()->user();
    if (!$authUser || ($authUser->id !== $user->id && !($authUser->is_admin ?? false))) {
        abort(403, 'Unauthorized action.');
    }
@endphp

<div class="max-w-2xl mx-auto px-4 py-8">
    <div class="mb-6">
        <a href="{{ route('users.show', auth()->id()) }}" class="text-primary hover:text-primary-dark" aria-label="Back to your profile">
            ← Back to Profile
        </a>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h1 class="text-3xl font-bold mb-2" id="add-credit-title">Add Credit</h1>
        <p class="text-gray-600 mb-6">Current Balance: <span class="font-semibold text-primary" aria-label="Current balance">€{{ number_format(auth()->user()->credit, 2) }}</span></p>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('users.credit.add', ['user' => $user->id]) }}" method="POST" aria-labelledby="add-credit-title">
            @csrf
            
            <div class="mb-6">
                <label class="block text-gray-700 font-semibold mb-3" id="select-amount-label">Select Amount</label>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3 mb-4" role="group" aria-labelledby="select-amount-label">
                    <button type="button" onclick="setAmount(10)" class="credit-option border-2 border-gray-300 hover:border-primary hover:bg-primary/5 rounded-lg py-4 px-6 text-center transition" aria-label="Add 10 euros">
                        <div class="text-2xl font-bold text-primary">€10</div>
                    </button>
                    <button type="button" onclick="setAmount(25)" class="credit-option border-2 border-gray-300 hover:border-primary hover:bg-primary/5 rounded-lg py-4 px-6 text-center transition" aria-label="Add 25 euros">
                        <div class="text-2xl font-bold text-primary">25€</div>
                    </button>
                    <button type="button" onclick="setAmount(50)" class="credit-option border-2 border-gray-300 hover:border-primary hover:bg-primary/5 rounded-lg py-4 px-6 text-center transition" aria-label="Add 50 euros">
                        <div class="text-2xl font-bold text-primary">50€</div>
                    </button>
                    <button type="button" onclick="setAmount(100)" class="credit-option border-2 border-gray-300 hover:border-primary hover:bg-primary/5 rounded-lg py-4 px-6 text-center transition" aria-label="Add 100 euros">
                        <div class="text-2xl font-bold text-primary">100€</div>
                    </button>
                    <button type="button" onclick="setAmount(250)" class="credit-option border-2 border-gray-300 hover:border-primary hover:bg-primary/5 rounded-lg py-4 px-6 text-center transition" aria-label="Add 250 euros">
                        <div class="text-2xl font-bold text-primary">250€</div>
                    </button>
                    <button type="button" onclick="setAmount(500)" class="credit-option border-2 border-gray-300 hover:border-primary hover:bg-primary/5 rounded-lg py-4 px-6 text-center transition" aria-label="Add 500 euros">
                        <div class="text-2xl font-bold text-primary">500€</div>
                    </button>
                </div>

                <label for="amount" class="block text-gray-700 mb-2">Or enter custom amount:</label>
                <input 
                    type="number" 
                    name="amount" 
                    id="amount" 
                    min="1" 
                    step="0.01" 
                    value="{{ old('amount') }}"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                    placeholder="Enter amount in euros"
                    required
                    aria-describedby="amount-desc"
                    autocomplete="off"
                >
                <span id="amount-desc" class="sr-only">Enter the amount you wish to add in euros. Minimum 1 euro.</span>
            </div>

            <div class="mb-6">
                <label for="payment_method" class="block text-gray-700 font-semibold mb-2">Payment Method</label>
                <select 
                    name="payment_method" 
                    id="payment_method" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                    required
                    aria-describedby="payment-method-desc"
                    autocomplete="off"
                >
                    <option value="">Select payment method</option>
                    <option value="credit_card">Credit Card</option>
                    <option value="debit_card">Debit Card</option>
                    <option value="paypal">PayPal</option>
                    <option value="bank_transfer">Bank Transfer</option>
                </select>
                <span id="payment-method-desc" class="sr-only">Choose your preferred payment method. Required field.</span>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <p class="text-sm text-blue-800">
                    <strong>Note:</strong> This is a demo environment. Credit will be added immediately upon submission.
                </p>
            </div>

            <div class="flex gap-3">
                <button 
                    type="submit" 
                    class="flex-1 bg-primary hover:bg-primary-dark text-white font-semibold py-3 px-6 rounded-lg transition"
                >
                    Add Credit
                </button>
                <a 
                    href="{{ route('users.show', auth()->id()) }}" 
                    class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-3 px-6 rounded-lg transition text-center"
                >
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function setAmount(amount) {
    document.getElementById('amount').value = amount;
    
    // Visual feedback
    document.querySelectorAll('.credit-option').forEach(btn => {
        btn.classList.remove('border-primary', 'bg-primary/10');
        btn.classList.add('border-gray-300');
    });
    event.target.closest('.credit-option').classList.remove('border-gray-300');
    event.target.closest('.credit-option').classList.add('border-primary', 'bg-primary/10');
}
</script>

@endsection