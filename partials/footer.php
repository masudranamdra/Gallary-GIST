<div class="bg-sky-600 mt-16">
  <footer class="container mx-auto justify-around px-4 py-10 grid gap-10 md:grid-cols-3 text-white">

    <div class="flex flex-col items-center md:items-start space-y-4">
      <img src="images/test1.png" class="h-28 rounded-md" alt="Gallery">

      <p class="text-sm text-center md:text-left text-gray-100">
        A modern image gallery platform showcasing high-quality visuals and creative collections.
      </p>

      <div class="flex gap-4">
        <i class="fa-brands fa-facebook text-xl hover:text-blue-600 hover:scale-110 transition"></i>
        <i class="fa-brands fa-twitter text-xl hover:text-sky-400 hover:scale-110 transition"></i>
        <i class="fa-brands fa-instagram text-xl hover:text-pink-400 hover:scale-110 transition"></i>
        <i class="fa-brands fa-linkedin text-xl hover:text-blue-700 hover:scale-110 transition"></i>
      </div>
    </div>


    <div class="flex flex-col items-center md:items-center space-y-3">
      <h3 class="font-semibold text-lg">Quick Links</h3>

      <a class="hover:text-gray-200 transition" href="index.php?page=home">Home</a>
      <a class="hover:text-gray-200 transition" href="index.php?page=gallery">Gallery</a>
      <a class="hover:text-gray-200 transition" href="index.php?page=about">About</a>
      <a class="hover:text-gray-200 transition" href="index.php?page=contact">Contact</a>
    </div>


    <div class="pl-16 md:items-end items-end mx-auto md:mx-0">
      <h3 class="text-lg font-semibold mb-3">Contact</h3>

      <p class="text-sm text-gray-100 mb-3">
        123 Main Street, City Center
      </p>

      <form action="#" method="POST" class="space-y-3">

        <input
          type="email"
          name="email"
          placeholder="Enter Your email"
          required
          class="w-full px-3 py-2 bg-slate-100 border rounded-md text-gray-700 focus:outline-none">

        <textarea
          name="message"
          rows="2"
          placeholder="Enter Your message"
          required
          class="w-full px-3 py-2 border bg-slate-100 rounded-md text-gray-700 focus:outline-none"></textarea>

        <button
          onclick="alert('Your 📧 E-mail is Successfully Sent')"
          type="submit"
          class="w-full bg-white text-sky-700 font-semibold
          py-2 rounded-md hover:bg-gray-100 transition">
          Send E-mail
        </button>
      </form>
    </div>

  </footer>


  <div class=" py-4 container mx-auto pb-10">
    <div class="flex justify-between">
      <p class="text-sm text-gray-300">
        &copy; 2024 GallerySite. All rights reserved.
      </p>
      <div class="flex justify-around gap-4 px-4">
        <p class="text-sm text-gray-300">
          <a class="hover:text-gray-200 transition" href="index.php?page=#">Privacy Policy</a>
        </p>
        <p class="text-sm text-gray-300">
          <a class="hover:text-gray-200 transition" href="index.php?page=#">Terms of Service</a>
        </p>
        <p class="text-sm text-gray-300">
          <a class="hover:text-gray-200 transition" href="index.php?page=#">Cookies</a>
        </p>
      </div>
    </div>
  </div>