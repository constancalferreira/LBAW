@extends('layouts.app')

@section('title', 'About Us - Bid n\' Buy')

@section('content')
<div class="bg-gray-50 py-20">
    <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
        <h1 class="text-5xl font-bold text-gray-900 mb-4">Bid 'n Buy</h1>
        <p class="text-lg text-gray-600 mb-8">Your trusted online auction platform where buyers and sellers meet to create amazing deals</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('auctions.create') }}" class="px-8 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors">
                Start Selling Now
            </a>
            <a href="{{ route('auctions.index') }}" class="px-8 py-3 bg-white text-blue-600 font-medium rounded-lg border-2 border-blue-600 hover:bg-blue-50 transition-colors">
                Explore Our Auctions
            </a>
        </div>
    </div>
</div>

<!-- What Makes Us Different Section -->
<section class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-4xl font-bold text-gray-900 mb-3">What Makes Us Different?</h2>
            <p class="text-lg text-gray-600">Our commitment to continuous improvement, trust and the creation of a global community.</p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            <!-- Feature 1 -->
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Continuous Innovation</h3>
                        <p class="text-gray-600">We continuously invest in new technologies to optimize the platform experience, ensuring we stay ahead of market demands and provide future-proof solutions.</p>
                    </div>
                </div>
            </div>

            <!-- Feature 2 -->
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M16 16c-1.5 1.5-3.5 2-6 2s-4.5-.5-6-2" />
                                <path d="M12 12L7 7" />
                                <path d="M12 12L17 7" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">User-Centric Experience</h3>
                        <p class="text-gray-600">Our design philosophy prioritizes simplicity and accessibility, making every interaction intuitive and stress-free for all users, regardless of technical skill.</p>
                    </div>
                </div>
            </div>

            <!-- Feature 3 -->
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Unwavering Trust & Reliability</h3>
                        <p class="text-gray-600">Built on pillars of reliability, our platform ensures maximum uptime and transaction security, fostering a climate of trust for every successful interaction.</p>
                    </div>
                </div>
            </div>

            <!-- Feature 4 -->
            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                <div class="flex items-start">
                    <div class="flex-shrink-0">
                        <div class="w-12 h-12 bg-blue-600 rounded-lg flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 2a15.3 15.3 0 0 0 4 10 15.3 15.3 0 0 0-4 10 15.3 15.3 0 0 0-4-10 15.3 15.3 0 0 0 4-10zM2 12h20" />
                            </svg>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Global Reach</h3>
                        <p class="text-gray-600">Connect with a vast network of buyers and sellers from around the world, opening up unparalleled opportunities for trade and expansion across all borders.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<div class="bg-gray-900 py-16">
    <div class="max-w-4xl mx-auto text-center px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-bold text-white mb-4">Ready to Start Bidding?</h2>
        <p class="text-gray-300 mb-8">
            Join thousands of satisfied users who have already discovered the excitement of Bid n' Buy
        </p>
        <a href="{{ route('register') }}" class="inline-block px-8 py-3 bg-white text-gray-900 font-medium rounded-lg hover:bg-gray-100 transition-colors">
            Create an Account
        </a>
    </div>
</div>

<!-- Statistics Section -->
<div class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
            <div>
                <div class="text-4xl font-bold text-gray-900 mb-2">44 million</div>
                <div class="text-gray-600">Transactions in 24 hours</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-gray-900 mb-2">$119 trillion</div>
                <div class="text-gray-600">Assets under holding</div>
            </div>
            <div>
                <div class="text-4xl font-bold text-gray-900 mb-2">46,000</div>
                <div class="text-gray-600">New users annually</div>
            </div>
        </div>
    </div>
</div>

<!-- Testimonials Section -->
<section class="bg-gray-50 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-gray-900 text-center mb-12">What Our Users Say</h2>
        
        <div class="grid md:grid-cols-2 gap-8 max-w-6xl mx-auto">
            <!-- Testimonial 1 -->
            <div class="bg-white rounded-lg shadow-md p-8 border border-gray-200">
                <p class="text-gray-700 mb-6">
                    "I used to spend hours browsing fairs and other websites for antiques. Bid n' Buy changed that completely. The simple filters helped me find a rare vintage chandelier in minutes! The best part is the bidding, it's so transparent. Everything from checkout to delivery was secure and fast. This is the only platform I use now."
                </p>
                <div class="flex items-center">
                    <img src="/about/carolina.jpg" alt="Carolina Ferreira" class="w-12 h-12 rounded-full" />
                    <div class="ml-4">
                        <div class="font-semibold text-gray-900">Carolina Ferreira</div>
                        <div class="text-sm text-gray-600">Antiques Collector</div>
                    </div>
                </div>
            </div>

            <!-- Testimonial 2 -->
            <div class="bg-white rounded-lg shadow-md p-8 border border-gray-200">
                <p class="text-gray-700 mb-6">
                    "As a seller of rare collectibles, dealing with non-paying bidders was a huge headache on other platforms. Bid n' Buy eliminates that risk completely. Listing my items here means I save time, reduce stress, and guarantee a successful, secure transaction every single time. It's the only platform where I feel safe selling my most valuable inventory."
                </p>
                <div class="flex items-center">
                    <img src="/about/pedro.jpg" alt="Pedro Monteiro" class="w-12 h-12 rounded-full" />
                    <div class="ml-4">
                        <div class="font-semibold text-gray-900">Pedro Monteiro</div>
                        <div class="text-sm text-gray-600">High-Value Seller</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Team Section -->
<section class="bg-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900 mb-3">Meet Our Team</h2>
            <p class="text-gray-600">We're a dynamic group of individuals who are passionate about what we do and dedicated to delivering the best results for our clients.</p>
        </div>
        
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 max-w-5xl mx-auto">
            <!-- Team Member 1 -->
            <div class="bg-gray-50 rounded-lg p-6 text-center border border-gray-200 hover:shadow-md transition-shadow">
                <img src="/about/carlos.jpg" alt="Carlos Cristelo" class="w-24 h-24 rounded-full mx-auto mb-4" />
                <h3 class="font-semibold text-gray-900">Carlos Cristelo</h3>
                <p class="text-sm text-gray-600">Developer</p>
            </div>

            <!-- Team Member 2 -->
            <a href="https://github.com/constancalferreira" target="_blank" class="bg-gray-50 rounded-lg p-6 text-center border border-gray-200 hover:shadow-md transition-shadow block">
                <img src="/about/cuca.jpg" alt="Constança Ferreira" class="w-24 h-24 rounded-full mx-auto mb-4" />
                <h3 class="font-semibold text-gray-900">Constança Ferreira</h3>
                <p class="text-sm text-gray-600">Developer</p>
            </a>

            <!-- Team Member 3 -->
            <a href="https://github.com/mipgit" target="_blank" class="bg-gray-50 rounded-lg p-6 text-center border border-gray-200 hover:shadow-md transition-shadow block">
                <img src="/about/ines.jpg" alt="Inês Pinho" class="w-24 h-24 rounded-full mx-auto mb-4" />
                <h3 class="font-semibold text-gray-900">Inês Pinho</h3>
                <p class="text-sm text-gray-600">Developer</p>
            </a>

            <!-- Team Member 4 -->
            <a href="https://gitlab.up.pt/up202307047" target="_blank" class="bg-gray-50 rounded-lg p-6 text-center border border-gray-200 hover:shadow-md transition-shadow block">
                <img src="/about/jose.jpg" alt="José Torres" class="w-24 h-24 rounded-full mx-auto mb-4" />
                <h3 class="font-semibold text-gray-900">José Torres</h3>
                <p class="text-sm text-gray-600">Developer</p>
            </a>
        </div>
    </div>
</section>
@endsection