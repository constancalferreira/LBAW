@extends('layouts.app')

@section('title', 'About Us - Bid n\' Buy')


@section('content')
<div class="text-center p-100">
    <h1 class="text-7xl font-bold text-gray-900">Bid 'n Buy</h1>
    <p class="text-gray-600">Your trusted online auction platform where buyers and sellers meet to create amazing deals</p>
    <div class="flex gap-6 justify-center">
        <button class="about-btn min-w-[240px]">Start Selling Now</button>
        <button class="about-btn min-w-[240px]">Explore Our Auctions</button>
    </div>
</div>

<section class=" py-20 sm:py-32">
  <div class="px-6 lg:px-8 lg:flex lg:gap-20 lg:items-start">
    
    <div class="lg:sticky lg:top-8 lg:w-1/3 text-center lg:text-left">
      <h2 class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl">What Makes Us Different?</h2>
      <p class="mt-4 text-xl text-gray-600">Our compromise with continuous improvement, trust and the craetion of a global community.</p>
    </div>
    
    <div class="mx-auto mt-16 max-w-2xl sm:mt-20 lg:mt-0 lg:max-w-none lg:w-2/3">
      <dl class="grid max-w-xl grid-cols-1 gap-x-8 gap-y-10 lg:max-w-none lg:grid-cols-2 lg:gap-y-16">
        
        <div class="relative pl-16">
          <dt class="text-base/7 font-semibold text-gray-900">
            <div class="absolute top-0 left-0 flex size-10 items-center justify-center rounded-lg bg-indigo-600">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-6">
                <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" />
              </svg>
            </div>
            Continuous Innovation
          </dt>
          <dd class="mt-2 text-base/7 text-gray-600">We continuously invest in new technologies to optimize the platform experience, ensuring we stay ahead of market demands and provide future-proof solutions.</dd>
        </div>
        
        <div class="relative pl-16">
          <dt class="text-base/7 font-semibold text-gray-900">
            <div class="absolute top-0 left-0 flex size-10 items-center justify-center rounded-lg bg-indigo-600">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-6">
                <circle cx="12" cy="12" r="10" />
                <path d="M16 16c-1.5 1.5-3.5 2-6 2s-4.5-.5-6-2" />
                <path d="M12 12L7 7" />
                <path d="M12 12L17 7" />
                <path d="M17 17a3 3 0 1 0 0-6 3 3 0 0 0 0 6z" />
              </svg>
            </div>
            User-Centric Experience
          </dt>
          <dd class="mt-2 text-base/7 text-gray-600">Our design philosophy prioritizes simplicity and accessibility, making every interaction intuitive and stress-free for all users, regardless of technical skill.</dd>
        </div>
        
        <div class="relative pl-16">
          <dt class="text-base/7 font-semibold text-gray-900">
            <div class="absolute top-0 left-0 flex size-10 items-center justify-center rounded-lg bg-indigo-600">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-6">
                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
              </svg>
            </div>
            Unwavering Trust & Reliability
          </dt>
          <dd class="mt-2 text-base/7 text-gray-600">Built on pillars of reliability, our platform ensures maximum uptime and transaction security, fostering a climate of trust for every successful interaction.</dd>
        </div>
        
        <div class="relative pl-16">
          <dt class="text-base/7 font-semibold text-gray-900">
            <div class="absolute top-0 left-0 flex size-10 items-center justify-center rounded-lg bg-indigo-600">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-6">
                <circle cx="12" cy="12" r="10" />
                <path d="M12 2a15.3 15.3 0 0 0 4 10 15.3 15.3 0 0 0-4 10 15.3 15.3 0 0 0-4-10 15.3 15.3 0 0 0 4-10zM2 12h20" />
              </svg>
            </div>
            Global Reach
          </dt>
          <dd class="mt-2 text-base/7 text-gray-600">Connect with a vast network of buyers and sellers from around the world, opening up unparalleled opportunities for trade and expansion across all borders.</dd>
        </div>
      </dl>
    </div>
  </div>
</section>

<div class="bg-gradient-to-r from-slate-900 to-slate-700 p-12 text-center">
    <h2 class="text-4xl font-bold mb-4">Ready to Start Bidding?</h2>
    <p class="text-gray-400">
        Join thousands of satisfied users who have already discovered the excitement of Bid n' Buy
    </p>
    <a href="{{ route('register') }}" class="bg-white text-slate-900 px-8 py-4 font-bold text-lg hover:bg-gray-100 transition">Create an Account</a>
</div>

<div class="bg-white sm:py-32">
  <div class="mx-auto max-w-7xl px-6 lg:px-8">
    <dl class="grid grid-cols-1 text-center lg:grid-cols-3">
      <div class="mx-auto flex max-w-xs flex-col gap-y-4">
        <dd class="font-semibold text-gray-900 sm:text-5xl">44 million</dd>
        <dt class="text-gray-600">Transactions in 24 hours</dt>
      </div>
      <div class="mx-auto flex max-w-xs flex-col gap-y-4">
        <dd class="font-semibold text-gray-900 sm:text-5xl">$119 trillion</dd>
        <dt class="text-gray-600">Assets under holding</dt>
      </div>
      <div class="mx-auto flex max-w-xs flex-col gap-y-4">
        <dd class="font-semibold text-gray-900 sm:text-5xl">46,000</dd>
        <dt class="text-gray-600">New users annually</dt>
      </div>
  </div>
</div>

<div class="mx-auto max-w-7xl px-6 lg:px-8">
        <h2 class="text-4xl font-bold text-center text-slate-700 mb-16">What Our Users Say</h2>
        
        <div class="grid lg:grid-cols-2 gap-10">
            <figure class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition duration-300  border-slate-800">
                <blockquote class="text-center text-xl text-gray-700 italic">
                    <p class="mb-4">"I used to spend hours browsing fairs and other websites for antiques. Bid n' Buy changed that completely. The simple filters helped me find a rare vintage chandelier in minutes! The best part is the bidding, it's so transparent. Everything from checkout to delivery was secure and fast. This is the only platform I use now."</p>
                </blockquote>
                <figcaption class="mt-6 flex flex-col items-center justify-center">
                    <img src="/about/carolina.jpg" alt="Carolina Ferreira" class="size-20 rounded-full" />
                    <div class="mt-4 text-base font-semibold text-gray-900">Carolina Ferreira</div>
                    <div class="text-sm text-gray-600">Antiques Collector</div>
                </figcaption>
            </figure>

            <figure class="bg-white p-8 rounded-xl shadow-lg hover:shadow-xl transition duration-300 border-slate-800">
                <blockquote class="text-center text-xl text-gray-700 italic">
                    <p class="mb-4">"As a seller of rare collectibles, dealing with non-paying bidders was a huge headache on other platforms. Bid n' Buy eliminates that risk completely. Listing my items here means I save time, reduce stress, and guarantee a successful, secure transaction every single time. It's the only platform where I feel safe selling my most valuable inventory."</p>
                </blockquote>
                <figcaption class="mt-6 flex flex-col items-center justify-center">
                    <img src="/about/pedro.jpg" alt="Pedro Monteiro" class="size-20 rounded-full" />
                    <div class="mt-4 text-base font-semibold text-gray-900">Pedro Monteiro</div>
                    <div class="text-sm text-gray-600">High-Value Seller</div>
                </figcaption>
            </figure>
        </div>
    </div>
</section>
  

<section class="py-16 sm:py-24">
    <div class="mx-auto max-w-7xl p-30 px-6 lg:px-8">
        <div class="l mx-auto text-center">
            <h2 class="text-3xl font-bold text-slate-900">Meet Our Team</h2>
            <p class="mt-4 text-lg text-gray-600">We're a dynamic group of individuals who are passionate about what we do and dedicated to delivering the best results for our clients.</p>
        </div>
        
        <ul role="list" class="mt-20 grid gap-x-8 gap-y-12 sm:grid-cols-2 lg:grid-cols-4 lg:gap-x-10 lg:gap-y-16">
            <li class="flex flex-col items-center text-center">
                <img src="/about/carlos.jpg" alt="Carlos Cristelo" class="size-28 rounded-full shadow-md" />
                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray-900">Carlos Cristelo</h3>
                    <p class="text-base text-slate-500">Developer</p>
                </div>
            </li>
            <li class="flex flex-col items-center text-center">
                <img src="/about/cuca.jpg" alt="Constança Ferreira" class="size-28 rounded-full shadow-md" />
                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray-900">Constança Ferreira</h3>
                    <p class="text-base text-slate-500">Developer</p>
                </div>
            </li>
            <li class="flex flex-col items-center text-center">
                <img src="/about/ines.jpg" alt="Inês Pinho" class="size-28 rounded-full shadow-md" />
                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray-900">Inês Pinho</h3>
                    <p class="text-base text-slate-500">Developer</p>
                </div>
            </li>
            <li class="flex flex-col items-center text-center">
                <img src="/about/jose.jpg" alt="José Torres" class="size-28 rounded-full shadow-md" />
                <div class="mt-6">
                    <h3 class="text-lg font-semibold text-gray-900">José Torres</h3>
                    <p class="text-base text-slate-500">Developer</p>
                </div>
            </li>
        </ul>
    </div>
</section>
</div>

 <h2 class="text-center text-slate-900">Contact Us</h2>
  <form action="#" class="mx-auto max-w-xl">
    <div class="grid grid-cols-1 gap-x-8 gap-y-6 sm:grid-cols-2">
      <div>
        <label for="first-name" class="text-gray-500">First name</label>
        <input id="first-name" type="text" name="first-name" autocomplete="given-name" class="block w-full rounded-md bg-white/5 px-3.5 py-2 text-base outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500" />
      </div>
      <div>
        <label for="last-name" class="text-gray-500">Last name</label>
        <input id="last-name" type="text" name="last-name" autocomplete="family-name" class="block w-full rounded-md bg-white/5 px-3.5 py-2 text-base outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500" />
      </div>
      <div class="sm:col-span-2">
        <label for="company" class="text-gray-500">Company</label>
        <input id="company" type="text" name="company" autocomplete="organization" class="block w-full rounded-md bg-white/5 px-3.5 py-2 text-base outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500" />
      </div>
      <div class="sm:col-span-2">
        <label for="email" class="text-gray-500">Email</label>
        <input id="email" type="email" name="email" autocomplete="email" class="block w-full rounded-md bg-white/5 px-3.5 py-2 text-base outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500" />
      </div>
      <div class="sm:col-span-2">
        <label for="phone-number" class="text-gray-500">Phone number</label>
        <input id="phone-number" type="text" name="phone-number" placeholder="968 456 789" class="block min-w-0 grow bg-transparent py-1.5 pr-3 pl-1 text-base placeholder:text-gray-500 focus:outline-none sm:text-sm/6" />
      </div>
      <div class="sm:col-span-2">
        <label for="message" class="text-gray-500">Message</label>
        <textarea id="message" name="message" rows="4" class="block w-full rounded-md bg-white/5 px-3.5 py-2 text-base outline-1 -outline-offset-1 outline-white/10 placeholder:text-gray-500 focus:outline-2 focus:-outline-offset-2 focus:outline-indigo-500"></textarea>
      </div>
    </div>
    <div>
      <button type="submit" class="block w-full rounded-md bg-indigo-500 px-3.5 py-2.5 text-center text-sm font-semibold shadow-xs hover:bg-indigo-400 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">Let's talk</button>
    </div>
  </form>
</div>
@endsection