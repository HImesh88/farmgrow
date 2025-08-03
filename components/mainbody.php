<?php
// mainbody.php
?>

<!-- Hero Section -->
<section class="md:mt-[10px] mt-[20px] h-100 flex justify-center items-center" id="home">
  <div class="py-8 px-4 mx-auto max-w-screen-xl text-center lg:py-16">
    <h1 class="mb-4 text-4xl font-extrabold tracking-tight leading-none md:text-5xl lg:text-6xl text-gray-900" id="hero-title">
      Farm<span class="text-green-700">Grow</span>, a saviour for farmers
    </h1>
    <p class="mb-8 text-lg font-normal lg:text-xl sm:px-16 lg:px-48 text-gray-700">
      A digital marketplace empowering farmers to list, connect, sell and get recents updates about agriculture and agricultural products.
    </p>
    <div class="flex flex-col space-y-4 sm:flex-row sm:justify-center sm:space-y-0 gap-3">
      <a href="buy.php" class="inline-flex justify-center items-center py-3 px-5 text-base font-medium text-center text-white rounded-lg bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300">
        See Products
        <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9" />
        </svg>
      </a>
      <a href="/government" class="inline-flex justify-center items-center py-3 px-5 text-base font-semibold text-center text-black rounded-lg bg-gray-200 hover:bg-gray-300 focus:ring-4 focus:ring-blue-300">
        Recents
        <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9" />
        </svg>
      </a>
    </div>
  </div>
</section>

<!-- Info Section -->
<section class="bg-gray-50">
  <div class="grid max-w-screen-xl px-4 py-8 mx-auto lg:gap-8 xl:gap-0 lg:py-16 lg:grid-cols-12">
    <div class="order-1 lg:order-none mr-auto place-self-center lg:col-span-7">
      <h1 class="max-w-2xl mb-4 text-4xl font-extrabold tracking-tight leading-none md:text-5xl xl:text-6xl">A BOON for farmers</h1>
      <p class="max-w-2xl mb-6 font-sm text-gray-900 lg:mb-8 md:text-lg lg:text-xl">
        Our platform connects farmers directly with buyers, eliminating middlemen for fairer prices. Farmers can easily list products, upload images, and manage orders through a simple interface. This digital marketplace expands market reach, simplifies sales, and supports sustainable agriculture. Designed for ease of use, it empowers farming communities while bringing transparency to agricultural trade.
      </p>
    </div>
    <div class="order-2 lg:order-none lg:mt-0 lg:col-span-5 flex justify-center">
      <img src="assets/hero-img.jpg" alt="mockup" class="rounded-2xl w-full max-w-md lg:max-w-full" />
    </div>
  </div>
</section>

<!-- Our Goals Section -->
<section class="bg-white py-12 px-4 sm:px-6 lg:px-8">
  <div class="max-w-7xl mx-auto">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Our Mission & Vision</h2>
      <p class="mt-4 max-w-2xl text-xl text-gray-600 mx-auto">
        Building a sustainable future for agriculture through technology
      </p>
    </div>
    <div class="grid grid-cols-1 gap-8 sm:grid-cols-2 lg:grid-cols-4">
      <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-green-100 text-green-600 mb-4">
          <i class="fas fa-leaf"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Sustainable Farming</h3>
        <p class="text-gray-600">
          Promote eco-friendly practices that protect the environment while increasing yields.
        </p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-blue-100 text-blue-600 mb-4">
          <i class="fas fa-handshake"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Fair Trade</h3>
        <p class="text-gray-600">
          Eliminate middlemen to ensure farmers receive fair compensation for their produce.
        </p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-yellow-100 text-yellow-600 mb-4">
          <i class="fas fa-chart-line"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Market Access</h3>
        <p class="text-gray-600">
          Connect farmers directly with buyers across regional and national markets.
        </p>
      </div>
      <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition-shadow duration-300">
        <div class="flex items-center justify-center h-12 w-12 rounded-md bg-purple-100 text-purple-600 mb-4">
          <i class="fas fa-mobile-alt"></i>
        </div>
        <h3 class="text-lg font-medium text-gray-900 mb-2">Digital Empowerment</h3>
        <p class="text-gray-600">
          Equip farmers with easy-to-use technology to manage their business efficiently.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Key Features Section -->
<section class="bg-gray-50 py-16 px-4 sm:px-6 lg:px-8">
  <div class="max-w-7xl mx-auto">
    <div class="text-center mb-12">
      <h2 class="text-3xl font-extrabold text-gray-900 sm:text-4xl">Why Farmers Choose Us</h2>
      <p class="mt-4 max-w-2xl text-xl text-gray-600 mx-auto">
        The complete solution for modern agricultural commerce
      </p>
    </div>
    <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-4">
      <div class="text-center">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-green-100 text-green-600 mb-4">
          <i class="fas fa-truck"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Direct Logistics</h3>
        <p class="text-gray-600">
          Our streamlined delivery network connects your farm directly to buyers with minimal handling.
        </p>
      </div>
      <div class="text-center">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-blue-100 text-blue-600 mb-4">
          <i class="fas fa-money-bill-wave"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Fair Pricing</h3>
        <p class="text-gray-600">
          Transparent pricing model ensures you get the best value for your harvest.
        </p>
      </div>
      <div class="text-center">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-yellow-100 text-yellow-600 mb-4">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Secure Payments</h3>
        <p class="text-gray-600">
          Guaranteed on-time payments with multiple withdrawal options.
        </p>
      </div>
      <div class="text-center">
        <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-purple-100 text-purple-600 mb-4">
          <i class="fas fa-user-friends"></i>
        </div>
        <h3 class="text-lg font-semibold text-gray-900 mb-2">Community Support</h3>
        <p class="text-gray-600">
          Join a network of farmers sharing knowledge and best practices.
        </p>
      </div>
    </div>
  </div>
</section>