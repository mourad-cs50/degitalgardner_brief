<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Poller+One&display=swap"
      rel="stylesheet"
    />

    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <title>DigiGarden</title>
  </head>

  <body class="bg-[#91BD97]">
   
    <div class="flex flex-col items-center justify-center text-center px-4">
      <h1
        class="text-teal-950 sm:text-4xl md:text-5xl lg:text-6xl font-extrabold mt-5"
      >
        Welcome to DigiGarden
      </h1>
    </div>

    <div class="min-h-screen flex items-center justify-center px-6">
      <div class="flex flex-col md:flex-row items-center gap-12">
        <div
          class="w-full max-w-md bg-white rounded-lg shadow dark:bg-gray-800"
        >
          <div class="lg: p-20 space-y-4 shadow md:space-y-6">
            <h1
              class="text-xl font-bold leading-tight tracking-tight text-gray-900 md:text-2xl dark:text-white"
            >
              log in
            </h1>

            <form action="register-post.php" method="POST" class="space-y-4 md:space-y-6">
         
              <div>
                <label
                  for="email"
                  class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                >
                  Your email
                </label>
                <input
                name = "loginmail"
                  type="email"
                  id="email"
                  placeholder="name@company.com"
                  class="w-full p-2.5 text-sm rounded-lg border bg-gray-50 text-gray-900 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
             
                />
              </div>

              <div>
                <label
                  for="password"
                  class="block mb-2 text-sm font-medium text-gray-900 dark:text-white"
                >
                  Password
                </label>
                <input
                  name = "loginpassword"
                  type="password"
                  id="password"
                  placeholder="••••••••"
                  class="w-full p-2.5 text-sm rounded-lg border bg-gray-50 text-gray-900 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
               
                />
              </div>

              
              <input
                name = "login"
                value = "login"
                type="submit" id="subbtn" 
                class="w-full cursor-pointer text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
            </input>
            </form>

            <?php
             if(isset($_SESSION['login_error'])){
                echo '<p class="text-red-500 mb-4">'.$_SESSION['login_error'].'</p>';
                unset($_SESSION['login_error']);
                  }
                     ?>
          </div>
        </div>
       
        </div>
      </div>
    </div>
  </body>
</html>
