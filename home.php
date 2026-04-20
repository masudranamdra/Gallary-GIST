<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Gallery</title>


  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body>


  <section class="container justify-between mx-auto px-4 md:py-10 py-12 grid md:grid-cols-2 gap-8 items-center">


    <div class="space-y-6 text-center md:text-left">

      <h1 class="text-4xl md:text-9xl md:mt-4 font-bold text-sky-900 animate-pulse">
        Hello...!
      </h1>

      <h2 class="text-3xl md:text-7xl font-extrabold text-blue-500">
        Welcome to <br> My Gallery
      </h2>

      <p class="text-gray-600 align-baseline justify-center text-lg md:text-2xl leading-relaxed">
        Explore a modern online gallery where creativity meets technology.
        Discover stunning visuals and unique collections available for everyone.
        Our platform is designed for simplicity and efficiency, allowing users to browse, preview, download, and interact with images effortlessly.
      </p>

      <a href="index.php?page=gallery">
        <button class="bg-sky-500 hover:bg-sky-600 md:mt-10  text-white font-semibold md:py-6 md:px-10 md:text-2xl py-3 px-6 rounded-lg text-lg transition duration-300 shadow-md">
          Explore Gallery
        </button>
      </a>

    </div>

    <div class="flex justify-end">
      <img src="images/test1.png" class="w-full max-w-md md:max-w-2xl animate-fadeIn" alt="Gallery Image">
    </div>

  </section>


  <section class="container mx-auto px-4 md:mt-20 py-12 grid md:grid-cols-2 gap-10 items-center">


    <div class="grid grid-cols-2 gap-3">
      <img src="https://picsum.photos/300?random=9" class="w-full h-40 md:h-48 object-cover rounded-lg hover:scale-105 transition duration-100">
      <img src="https://picsum.photos/300?random=10" class="w-full h-40 md:h-48 object-cover rounded-lg hover:scale-105 transition duration-100">
      <img src="https://picsum.photos/300?random=11" class="w-full h-40 md:h-48 object-cover rounded-lg hover:scale-105 transition duration-100">
      <img src="https://picsum.photos/300?random=12" class="w-full h-40 md:h-48 object-cover rounded-lg hover:scale-105 transition duration-100">
    </div>


    <div class="space-y-4 md:-mb-38 md:-mt-42 text-center md:text-left">

      <h2 class="text-3xl md:text-5xl font-bold text-sky-900">
        About Our Gallery
      </h2>

      <p class="text-gray-600 leading-relaxed text-base md:text-lg">
        This gallery website is built using PHP and Tailwind CSS, designed to deliver a clean, modern, and responsive user experience.
        Visitors can explore curated image collections, learn about our mission, and connect with us easily.
      </p>

      <p class="text-gray-600 leading-relaxed text-base md:text-lg">
        The platform focuses on simplicity, fast performance, and visual appeal. Each section is carefully structured
        to help users navigate and enjoy the gallery content without distraction.
      </p>
      <p class="text-gray-600 leading-relaxed text-base md:text-lg">
        Our image gallery is a modern and professionally designed platform that showcases high-quality visual content in an organized and user-friendly way. It allows users to explore a wide range of images across different categories such as nature, lifestyle, technology, and creative arts. Each image is carefully selected, optimized, and categorized to ensure the best viewing experience. The system is built with responsive design, making it fully accessible on all devices including mobile, tablet, and desktop.
      </p>

    </div>

  </section>

  <section>
    <div class="mx-auto text-center mt-30">
      <h1 class="text-3xl md:text-5xl font-bold text-sky-900">How to Download Images from Browser</h1>
      <p class="text-gray-600 mt-2 align-baseline justify-center text-lg md:text-2xl leading-relaxed">Simple step-by-step guide for beginners</p>
    </div>
    <div>
      <div class="max-w-6xl mx-auto py-10 px-5 space-y-10">


        <div class="grid md:grid-cols-2 gap-6 items-center bg-white p-6 rounded-xl shadow">

          <img src="images/down1.png" alt="Right Click Image"
            class="rounded-lg shadow-md hover:scale-105 transition duration-300">


          <div>
            <h2 class="text-xl justify-start text-start font-semibold text-sky-900">Step 1: Right Click on Image</h2>
            <p class="mt-3 text-gray-600">
              To download an image from a browser, first visit any website and locate the image you want to save. Once you find it, move your mouse cursor over the image and click the right button on your mouse. This action will open a context menu with several options related to that image.
            </p>
          </div>

        </div>


        <div class="grid md:grid-cols-2 gap-6 items-center bg-white p-6 rounded-xl shadow">


          <img src="images/down2.png" alt="Save Image Option"
            class="rounded-lg shadow-md hover:scale-105 transition duration-300">

          <div>
            <h2 class="text-xl font-semibold text-sky-900">Step 2: Click "Save Image As"</h2>
            <p class="mt-3 text-gray-600">
              After right-clicking on the image, a menu will appear on the screen. From this menu, look for the option labeled
              <strong>"Save Image As"</strong> and click on it. This option allows you to save the selected image directly to your device.
            </p>
          </div>

        </div>

        <div class="grid md:grid-cols-2 gap-6 items-center bg-white p-6 rounded-xl shadow">

          <img src="images/down3.png" alt="Download Location"
            class="rounded-lg shadow-md hover:scale-105 transition duration-300">

          <div>
            <h2 class="text-xl font-semibold text-sky-900">Step 3: Choose Location & Save</h2>
            <p class="mt-3 text-gray-600">
              Once you click “Save Image As,” a new window will open where you can choose the location to save the image. Select a folder such as Desktop, Downloads, or any preferred directory on your computer. After selecting the location, click the “Save” button. The image will then be downloaded and stored in your chosen folder.
            </p>
          </div>

        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 pt-20 md:grid-cols-3 lg:grid-cols-4 gap-6 items-center mx-auto">
          <div class="bg-white p-4 rounded-xl shadow-md hover:shadow-lg w-full max-w-xs text-center">
            <img class="mx-auto h-[150px] mb-4 rounded-lg" src="images/g (1).png" alt="">
            <h2 class="text-lg font-semibold mb-3">Creative Blog One</h2>
            <a href="index.php?page=updete">
              <button class="bg-sky-500 text-white px-4 py-2 rounded-md hover:bg-sky-700 transition">
                Read More →
              </button>
            </a>
          </div>
          <div class="bg-white p-4 rounded-xl shadow-md hover:shadow-lg w-full max-w-xs text-center">
            <img class="mx-auto h-[150px] mb-4 rounded-lg" src="images/g (2).png" alt="">
            <h2 class="text-lg font-semibold mb-3">Creative Blog One</h2>
            <a href="index.php?page=updete">
              <button class="bg-sky-500 text-white px-4 py-2 rounded-md hover:bg-sky-700 transition">
                Read More →
              </button>
            </a>
          </div>
          <div class="bg-white p-4 rounded-xl shadow-md hover:shadow-lg w-full max-w-xs text-center">
            <img class="mx-auto h-[150px] mb-4 rounded-lg" src="images/g (4).png" alt="">
            <h2 class="text-lg font-semibold mb-3">Creative Blog One</h2>
            <a href="index.php?page=updete">
              <button class="bg-sky-500 text-white px-4 py-2 rounded-md hover:bg-sky-700 transition">
                Read More →
              </button>
            </a>
          </div>
          <div class="bg-white p-4 rounded-xl shadow-md hover:shadow-lg w-full max-w-xs text-center">
            <img class="mx-auto h-[150px] mb-4 rounded-lg" src="images/g (3).png" alt="">
            <h2 class="text-lg font-semibold mb-3">Creative Blog One</h2>
            <a href="index.php?page=updete">
              <button class="bg-sky-500 text-white px-4 py-2 rounded-md hover:bg-sky-700 transition">
                Read More →
              </button>
            </a>
          </div>
        </div>
      </div>
  </section>




  <style>
    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(20px);
      }

      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .animate-fadeIn {
      animation: fadeIn 1s ease-in-out;
    }
  </style>

</body>

</html>