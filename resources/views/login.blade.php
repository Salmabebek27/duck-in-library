<html lang="en">
 <head>
  <meta charset="utf-8"/>
  <meta content="width=device-width, initial-scale=1" name="viewport"/>
  <title>
   Login Admin Pattiencc
  </title>
  <script src="https://cdn.tailwindcss.com">
  </script>
  <link href="https://fonts.googleapis.com/css2?family=Quicksand&amp;display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="../../css/loginregister.css">
 </head>
 <body>
  <div class="container1">
   <div class="container2">
    <img alt="Logo Duck" class="logo-duck" src="img/bebek.jpg"/>
    <h1 class="judul-hal">
     Login Admin Pattiencc
    </h1>
    <form action="php/login.php" class="login-form" method="POST">
     <input class="login-input" name="username" placeholder="Username" required="" type="text"/>
     <input class="login-input" name="namalengkap" placeholder="Nama Lengkap" required="" type="text"/>
     <input class="login-input" name="email" placeholder="Email" required="" type="email"/>
     <input class="login-input password" name="password" placeholder="Password" required="" type="password"/>
     <button class="tombol-login" type="submit">
      LOGIN
     </button>
     <a href="login.html" class="text-link">Login</a>
    </form>
   </div>
  </div>
 </body>
</html>