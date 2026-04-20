<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title>My Gallery</title>
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

  <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />

</head>

<body>
  <nav>
    <div class="container mx-auto px-4 py-6 flex justify-between items-center">


      <h2 class="text-xl md:text-2xl font-bold text-sky-500">
        My Gallery
      </h2>


      <input type="checkbox" id="menu-toggle" class="hidden">


      <label for="menu-toggle" class="md:hidden text-white text-2xl cursor-pointer">
        ☰
      </label>


      <div class="hidden md:flex items-center gap-6 text-sky-500 font-medium">
        <a class="hover:text-gray-200 text-xl transition" href="index.php?page=home">Home</a>
        <a class="hover:text-gray-200 text-xl transition" href="index.php?page=about">About</a>
        <a class="hover:text-gray-200 text-xl transition" href="index.php?page=contact">Contact</a>
      </div>


      <div class="hidden md:block">
        <a href="index.php?page=blog">
          <button class="bg-gray-100 text-sky-600 font-semibold py-2 px-4 rounded-lg hover:bg-gray-300 transition">
          Explore
        </button>
        </a>
      </div>

    </div>
    


    <div class="max-h-0 overflow-hidden transition-all duration-300 bg-sky-400 px-4 space-y-2 text-white 
              peer-checked:max-h-96" id="mobileMenu">

      <a class="block hover:bg-sky-500 px-3 py-2 rounded" href="index.php?page=home">Home</a>
      <a class="block hover:bg-sky-500 px-3 py-2 rounded" href="index.php?page=gallery">Gallery</a>
      <a class="block hover:bg-sky-500 px-3 py-2 rounded" href="index.php?page=about">About</a>
      <a class="block hover:bg-sky-500 px-3 py-2 rounded" href="index.php?page=contact">Contact</a>

      <a href="index.php?page=gallery">
        <button class="w-full mt-2 bg-white text-sky-600 py-2 rounded-lg">
          Explore
        </button>
      </a>
    </div>
  </nav>

  </div>
  </nav>