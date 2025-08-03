<?php
$current_page = basename($_SERVER['PHP_SELF']);

function isActive($page) {
    global $current_page;
    return $current_page === $page ? "text-white bg-green-700 md:bg-transparent md:text-green-700 font-bold" : "text-gray-900 hover:bg-gray-100 md:hover:text-green-600 md:hover:bg-transparent";
}
?>

<nav class="relative">
  <div class="max-w-screen-xl flex items-center justify-between mx-auto p-4">
    
    <!-- Logo -->
    <a href="/" class="flex items-center space-x-3 rtl:space-x-reverse text-2xl sm:text-3xl font-bold">
  <img src="assets/f3.png" alt="" width="50">
  <span class="hidden sm:inline">
    Farm<span class="text-green-700">Grow</span>
  </span>
</a>


    <!-- Nav Links -->
    <div id="navbar-dropdown" class="hidden absolute top-full left-0 w-full md:static md:block md:w-auto bg-white shadow-md md:shadow-none rounded-b-md md:rounded-none md:flex-grow md:flex md:justify-center z-40">
      <ul class="flex flex-col font-semibold uppercase p-4 md:p-0 mt-2 md:mt-0 border border-gray-100 md:border-0 rounded-lg md:rounded-none bg-gray-50 md:flex-row md:space-x-8 rtl:space-x-reverse text-sm sm:text-md">
        <li><a href="/" class="block py-2 px-3 rounded-sm md:p-0 transition-all duration-200 <?= isActive('index.php') ?>">Home</a></li>
        <li><a href="/buy.php" class="block py-2 px-3 rounded-sm md:p-0 transition-all duration-200 <?= isActive('buy.php') ?>">Buy</a></li>
        <li><a href="/sell.php" class="block py-2 px-3 rounded-sm md:p-0 transition-all duration-200 <?= isActive('sell.php') ?>">Sell</a></li>
        <li><a href="/government" class="block py-2 px-3 rounded-sm md:p-0 transition-all duration-200 <?= isActive('government/index.php') ?>">Goverment Portal</a></li>
      </ul>
    </div>

    <!-- Profile Pic with Dropdown (Large Screens) -->
    <?php if (!empty($_SESSION['profile_pic'])): ?>
    <div class="relative hidden md:block ml-auto">
      <img src="<?= $_SESSION['profile_pic'] ?>" 
           alt="Profile" 
           onclick="toggleProfileInfo()" 
           class="cursor-pointer rounded-full border-2 border-green-700 object-cover w-10 h-10" />

      <div id="profile-info" class="hidden absolute right-0 mt-2 w-52 bg-white border border-gray-200 rounded-lg shadow-lg p-4 z-50 text-sm space-y-2">
        <p class="font-semibold text-gray-800"><?= $_SESSION['full_name'] ?? 'Guest'; ?></p>
        <p class="text-gray-600"><?= $_SESSION['phone_number'] ?? ''; ?></p>
        <a href="profile.php" class="text-blue-600 font-semibold ">See Profile</a>
        <hr class="my-2">
        <a href="logout.php" class="block text-center text-white bg-red-500 hover:bg-red-600 rounded-md px-3 py-1 font-medium">Logout</a>
      </div>
    </div>
    <?php endif; ?>

    <!-- Small screen: profile pic + menu button container -->
    <div class="flex md:hidden items-center space-x-2 ml-auto relative">
      <img src="<?= $_SESSION['profile_pic'] ?? 'default.png' ?>" 
           onclick="toggleProfileInfoMobile()" 
           alt="Profile" 
           class="cursor-pointer rounded-full border-2 border-green-700 object-cover w-8 h-8" />
      
      <button type="button" onclick="toggleNavbar()" class="cursor-pointer inline-flex items-center p-1.5 w-8 h-8 justify-center text-sm text-black rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-gray-200" aria-controls="navbar-dropdown" aria-expanded="false">
        <span class="sr-only">Open main menu</span>
        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 17 14">
          <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M1 1h15M1 7h15M1 13h15" />
        </svg>
      </button>

      <!-- Profile Info Dropdown (Small Screens Only) -->
      <div id="profile-info-mobile" class="hidden absolute right-0 top-12 w-52 bg-white border border-gray-200 rounded-lg shadow-lg p-4 z-50 text-sm space-y-2">
        <p class="font-semibold text-gray-800"><?= $_SESSION['full_name'] ?? 'Guest'; ?></p>
        <p class="text-gray-600"><?= $_SESSION['phone_number'] ?? ''; ?></p>
        <a href="profile.php" class="text-blue-600 font-semibold">See Profile</a>
        <hr class="my-2">
        <a href="logout.php" class="block text-center text-white bg-red-500 hover:bg-red-600 rounded-md px-3 py-1 font-medium">Logout</a>
      </div>
    </div>
  </div>
</nav>

<!-- JavaScript -->
<script>
  function toggleNavbar() {
    const nav = document.getElementById('navbar-dropdown');
    nav.classList.toggle('hidden');
    nav.classList.toggle('block');
  }

  function toggleProfileInfo() {
    const info = document.getElementById('profile-info');
    if (info) info.classList.toggle('hidden');
  }

  function toggleProfileInfoMobile() {
    const infoMobile = document.getElementById('profile-info-mobile');
    if (infoMobile) infoMobile.classList.toggle('hidden');
  }

  document.addEventListener('click', function(e) {
    const profileInfo = document.getElementById('profile-info');
    const profilePic = document.querySelector('img[onclick="toggleProfileInfo()"]');

    const profileInfoMobile = document.getElementById('profile-info-mobile');
    const profilePicMobile = document.querySelector('img[onclick="toggleProfileInfoMobile()"]');

    // Desktop
    if (profileInfo && !profileInfo.contains(e.target) && !profilePic.contains(e.target)) {
      profileInfo.classList.add('hidden');
    }

    // Mobile
    if (profileInfoMobile && !profileInfoMobile.contains(e.target) && !profilePicMobile.contains(e.target)) {
      profileInfoMobile.classList.add('hidden');
    }
  });
</script>
