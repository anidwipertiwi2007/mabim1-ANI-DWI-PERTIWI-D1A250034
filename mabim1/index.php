<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--Ini Judul-->
    <title>Mabim Fasilkom 2025</title>
    <link rel="icon" href="assets/img/logo.png" />
    <!-- css internal -->
     <!-- <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }
        body {
            margin: 0;
            height: 100vh;
            background: rgb(159, 101, 101);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-class {
            background-color: rgb(255, 255, 255);
            padding: 30px;
            width: 350px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        .judul-login {
            color: rgb(0, 0, 0);
        } -->
     </style>
     <!-- css external -->
      <link rel="stylesheet" href="assets/css/style.css"/>
</head>
<body>
    <!-- <h1>hello word</h1>
    <h2></h2> -->
    <div class="login-class">
        <center><h2 class="judul-login" style="color: rgb(0, 0, 0);">LOGIN</h2></center>
        <form action="login.php" method="post" onsubmit="return validasi();">
            <b>
            <label for="">Username :</label>
            <input type="text" name="username"/>
            <label for="">Password :</label>
            <input type="password" name="password" />


            <div class="error" id="errorMsg"></div>
            <input type="submit" value="login" class="login-button"/>
        </form>
    </b>
    </div>
    <script src="assets/js/script.js"></script>
</body>
</html>