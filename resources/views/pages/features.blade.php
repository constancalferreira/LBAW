@extends('layouts.app')

@section('title', 'Features - Bid n\' Buy')

@section('content')
<div class="bg-gradient-to-b from-gray-50 to-white py-20">
    <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
        <h1 class="text-5xl font-bold text-gray-900 mb-4">Built for Modern Auctions</h1>
        <p class="text-lg text-gray-600">Experience the next generation of online bidding with powerful features designed for buyers and sellers</p>
    </div>
</div>


<section class="bg-white py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            <div class="feature-card group">
                <div class="feature-icon-wrapper">
                    <div class="feature-icon bg-gradient-to-br from-blue-500 to-blue-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                </div>
                <h3 class="feature-title">Smart Auto-Bidding</h3>
                <p class="feature-description">Set your maximum price and let our intelligent system bid automatically on your behalf. Never miss an auction while staying within your budget.</p>
            </div>

            <div class="feature-card group">
                <div class="feature-icon-wrapper">
                    <div class="feature-icon bg-gradient-to-br from-purple-500 to-purple-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/>
                        </svg>
                    </div>
                </div>
                <h3 class="feature-title">Real-Time Notifications</h3>
                <p class="feature-description">Stay informed with instant alerts for new bids, auction endings, and wins. Never miss a critical moment in your favorite auctions.</p>
            </div>

            <div class="feature-card group">
                <div class="feature-icon-wrapper">
                    <div class="feature-icon bg-gradient-to-br from-green-500 to-green-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="9" cy="21" r="1"/>
                            <circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                        </svg>
                    </div>
                </div>
                <h3 class="feature-title">Instant Buy Now</h3>
                <p class="feature-description">Can't wait for the auction to end? Purchase items immediately with our Buy Now feature and secure your item instantly.</p>
            </div>

            
            <div class="feature-card group">
                <div class="feature-icon-wrapper">
                    <div class="feature-icon bg-gradient-to-br from-orange-500 to-orange-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </div>
                </div>
                <h3 class="feature-title">Advanced Search & Filters</h3>
                <p class="feature-description">Find exactly what you're looking for with powerful search capabilities, filters by category, price range, and custom sorting options.</p>
            </div>

            <div class="feature-card group">
                <div class="feature-icon-wrapper">
                    <div class="feature-icon bg-gradient-to-br from-yellow-500 to-yellow-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                        </svg>
                    </div>
                </div>
                <h3 class="feature-title">Trust & Reputation System</h3>
                <p class="feature-description">Build your reputation with our rating system. View seller ratings, reviews, and transaction history to bid with confidence.</p>
            </div>

            <div class="feature-card group">
                <div class="feature-icon-wrapper">
                    <div class="feature-icon bg-gradient-to-br from-red-500 to-red-600">
                        <svg xmlns="http://www.w3.org/2000/svg" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                </div>
                <h3 class="feature-title">Secure & Protected</h3>
                <p class="feature-description">Bid and sell with peace of mind. Our platform includes fraud protection, secure payments, user moderation, and admin oversight.</p>
            </div>

        </div>
    </div>
</section>

<section class="bg-gradient-to-b from-white to-gray-50 py-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-3">How It Works</h2>
            <p class="text-lg text-gray-600">Simple steps to start buying and selling</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="step-card" onmouseenter="activateStep(1)" onmouseleave="deactivateStep(1)">
                <div class="step-number-wrapper">
                    <div class="step-number" id="step-1">
                        <span class="step-num">1</span>
                        <svg class="step-icon hidden" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                            <circle cx="12" cy="7" r="4"/>
                        </svg>
                    </div>
                    <div class="step-connector"></div>
                </div>
                <h3 class="step-title">Create Account</h3>
                <p class="step-description">Sign up in seconds and verify your email to get started with bidding and selling</p>
            </div>

            <div class="step-card" onmouseenter="activateStep(2)" onmouseleave="deactivateStep(2)">
                <div class="step-number-wrapper">
                    <div class="step-number" id="step-2">
                        <span class="step-num">2</span>
                        <svg class="step-icon hidden" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"/>
                            <path d="m21 21-4.35-4.35"/>
                        </svg>
                    </div>
                    <div class="step-connector"></div>
                </div>
                <h3 class="step-title">Browse or List</h3>
                <p class="step-description">Search for items to bid on or create your own auction listing to sell</p>
            </div>

            <div class="step-card" onmouseenter="activateStep(3)" onmouseleave="deactivateStep(3)">
                <div class="step-number-wrapper">
                    <div class="step-number" id="step-3">
                        <span class="step-num">3</span>
                        <svg class="step-icon hidden" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 2v20M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/>
                        </svg>
                    </div>
                    <div class="step-connector"></div>
                </div>
                <h3 class="step-title">Place Bids</h3>
                <p class="step-description">Bid manually or set up auto-bidding to compete automatically within your budget</p>
            </div>

            <div class="step-card" onmouseenter="activateStep(4)" onmouseleave="deactivateStep(4)">
                <div class="step-number-wrapper">
                    <div class="step-number" id="step-4">
                        <span class="step-num">4</span>
                        <svg class="step-icon hidden" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                            <polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                    </div>
                </div>
                <h3 class="step-title">Win & Transact</h3>
                <p class="step-description">Win auctions, complete secure transactions, and rate sellers to build trust</p>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-20">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Everything You Need</h2>
            <p class="text-gray-600">Plus many more features to enhance your auction experience</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h4 class="font-semibold text-gray-900">Follow Auctions</h4>
                    <p class="text-gray-600 text-sm">Track your favorite items without placing a bid</p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h4 class="font-semibold text-gray-900">Smart Deadline Extension</h4>
                    <p class="text-gray-600 text-sm">Auctions extend when last-minute bids are placed</p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h4 class="font-semibold text-gray-900">Complete Bid History</h4>
                    <p class="text-gray-600 text-sm">View all bids and competition for any auction</p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h4 class="font-semibold text-gray-900">Category Browsing</h4>
                    <p class="text-gray-600 text-sm">Explore items organized by category</p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h4 class="font-semibold text-gray-900">Account Management</h4>
                    <p class="text-gray-600 text-sm">Full control over your profile, credit, and data</p>
                </div>
            </div>

            <div class="flex items-start">
                <div class="flex-shrink-0">
                    <svg class="w-6 h-6 text-blue-600 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div class="ml-3">
                    <h4 class="font-semibold text-gray-900">Report System</h4>
                    <p class="text-gray-600 text-sm">Help maintain a safe community by reporting issues</p>
                </div>
            </div>
        </div>
    </div>
</section>

<div class="bg-gray-900  py-20">
    <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-white mb-4">Ready to Get Started?</h2>
        <p class="text-gray-300 mb-8">
            Join thousands of users already enjoying these features
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}" class="px-8 py-3 bg-white text-gray-900 font-semibold rounded-lg hover:bg-gray-100 transition-colors shadow-lg">
                Create Account
            </a>
            <a href="{{ route('auctions.index') }}" class="px-8 py-3 bg-transparent text-white font-semibold rounded-lg border-2 border-white hover:bg-white hover:text-gray-900 transition-colors">
                Browse Auctions
            </a>
        </div>
    </div>
</div>

<script>
function activateStep(stepNum) {
    const stepEl = document.getElementById(`step-${stepNum}`);
    const numSpan = stepEl.querySelector('.step-num');
    const iconSvg = stepEl.querySelector('.step-icon');
    
    numSpan.classList.add('hidden');
    iconSvg.classList.remove('hidden');
    stepEl.classList.add('step-active');
}

function deactivateStep(stepNum) {
    const stepEl = document.getElementById(`step-${stepNum}`);
    const numSpan = stepEl.querySelector('.step-num');
    const iconSvg = stepEl.querySelector('.step-icon');
    
    numSpan.classList.remove('hidden');
    iconSvg.classList.add('hidden');
    stepEl.classList.remove('step-active');
}
</script>

<style>
.feature-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 2rem;
    transition: all 0.3s ease;
}

.feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
    border-color: #3b82f6;
}

.feature-icon-wrapper {
    margin-bottom: 1.5rem;
}

.feature-icon {
    width: 4rem;
    height: 4rem;
    border-radius: 1rem;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s ease;
}

.feature-card:hover .feature-icon {
    transform: scale(1.1) rotate(5deg);
}

.feature-title {
    font-size: 1.25rem;
    font-weight: 700;
    color: #111827;
    margin-bottom: 0.75rem;
}

.feature-description {
    color: #6b7280;
    line-height: 1.6;
}

/* Step Cards */
.step-card {
    background: white;
    border: 1px solid #e5e7eb;
    border-radius: 1rem;
    padding: 1.5rem;
    transition: all 0.3s ease;
    cursor: pointer;
}

.step-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
    border-color: #3b82f6;
}

.step-number-wrapper {
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 1.5rem;
    position: relative;
}

.step-number {
    width: 4rem;
    height: 4rem;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    font-size: 1.5rem;
    font-weight: 700;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
    transition: all 0.3s ease;
    position: relative;
    z-index: 2;
}

.step-active {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important;
    box-shadow: 0 6px 20px rgba(16, 185, 129, 0.5) !important;
}

.step-connector {
    position: absolute;
    right: -3rem;
    width: 3rem;
    height: 2px;
    background: #e5e7eb;
    z-index: 1;
}

@media (max-width: 1024px) {
    .step-connector {
        display: none;
    }
}

.step-card:last-child .step-connector {
    display: none;
}

.step-title {
    font-size: 1.125rem;
    font-weight: 700;
    color: #111827;
    margin-bottom: 0.5rem;
    text-align: center;
}

.step-description {
    color: #6b7280;
    font-size: 0.875rem;
    line-height: 1.5;
    text-align: center;
}

.step-icon {
    transition: opacity 0.3s ease;
}
</style>
@endsection