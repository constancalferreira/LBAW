@extends('layouts.app')

@section('title', 'About Us - Bid n\' Buy')


@section('content')
<div class="text-center p-110">
    <h1 class="text-7xl font-bold text-gray-900">Bid 'n Buy</h1>
    <p class="text-gray-600">Your trusted online auction platform where buyers and sellers meet to create amazing deals</p>
    <div class="flex gap-6 justify-center">
        <button class="about-btn min-w-[240px]">Start Selling Now</button>
        <button class="about-btn min-w-[240px]">Explore Our Auctions</button>
    </div>
</div>

<div class="bg-gradient-to-r from-slate-900 to-slate-700 text-white  p-12 text-center">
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

<h2 class="text-4xl font-bold text-center bg-clip-text text-gray-400">Our Users </h2>
<div class="flex gap-10 justify-center">
    <div class="mx-auto lg:max-w-6xl">
        <div class="text-center text-xl/8 text-gray-900 sm:text-2xl/9">
            <p>I used to spend hours browsing fairs and other websites for antiques. Bid n' Buy changed that completely. The simple filters helped me find a rare vintage chandelier in minutes! Everything from checkout to delivery was secure and fast. This is the only platform I use now!</p>
    </div>
          <figcaption class="mt-10">
            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="mx-auto size-10 rounded-full" />
            <div class="mt-4 flex items-center justify-center space-x-3 text-base">
            <div class="mt-4 flex items-center justify-center space-x-3 text-base">
              <div class="font-semibold text-gray-900">Maria Luíza</div>
              <div class="text-gray-600">Antiques Buyer</div>
            </div>
          </figcaption>
    </div>

    <div class="mx-auto lg:max-w-6xl">
        <div class="text-center text-xl/8 text-gray-900 sm:text-2xl/9">
            <p>As a seller of rare collectibles, dealing with non-paying bidders was a huge headache on other platforms. Bid n' Buy eliminates that risk completely. Listing my items here means I save time, reduce stress, and guarantee a successful, secure transaction every single time.</p>
        </div>
          <figcaption class="mt-10">
            <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="mx-auto size-10 rounded-full" />
            <div class="mt-4 flex items-center justify-center space-x-3 text-base">
            <div class="mt-4 flex items-center justify-center space-x-3 text-base">
              <div class="font-semibold text-gray-900">Pedro Monteiro</div>
              <div class="text-gray-600">Collections Seller</div>
            </div>
          </figcaption>
    </div>
</div>
  

<div class="p-40 ">
    <h2 class="font-semibold text-gray-900 text-center">Meet Our Team</h2>
    <p class="mt-6 text-gray-600 text-center">We're a dynamic group of individuals who are passionate about what we do and dedicated to delivering the best results for our clients.</p>
    
    <div class="grid gap-10 px-6 lg:px-8 xl:grid-cols-2 ">
       <div class="flex items-center justify-center gap-x-10">
             <img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-16 rounded-full outline-1 -outline-offset-1 outline-black/5" />
             <div>
               <h3 class="text-gray-900">Carlos Cristelo</h3>
               <p class="text-gray-500">Developer</p>
             </div>
           </div><div class="flex items-center justify-center gap-x-10">
             <img src="https://images.unsplash.com/photo-1519244703995-f4e0f30006d5?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-16 rounded-full outline-1 -outline-offset-1 outline-black/5" />
             <div>
               <h3 class="text-base/7 font-semibold tracking-tight text-gray-900">Constança Ferreira</h3>
               <p class="text-gray-500">Developer</p>
             </div>
           </div><div class="flex items-center justify-center gap-x-10">
             <img src="https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-16 rounded-full outline-1 -outline-offset-1 outline-black/5" />
             <div>
               <h3 class="text-base/7 font-semibold tracking-tight text-gray-900">Inês Pinho</h3>
               <p class="text-gray-500">Developer</p>
             </div>
           </div><div class="flex items-center justify-center gap-x-10">
             <img src="https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-1.2.1&ixid=eyJhcHBfaWQiOjEyMDd9&auto=format&fit=facearea&facepad=2&w=256&h=256&q=80" alt="" class="size-16 rounded-full outline-1 -outline-offset-1 outline-black/5" />
             <div>
               <h3 class="text-base/7 font-semibold tracking-tight text-gray-900">José Torres</h3>
               <p class="text-gray-500">Developer</p>
             </div>
           </div>
       </ul>
     </div>
</div>


</div>
@endsection