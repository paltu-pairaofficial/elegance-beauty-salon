<?php
session_start();
include "../db.php";

$error = "";


// if ($_SERVER["REQUEST_METHOD"] == "POST") {
//     $username = trim($_POST["username"]);

//     $password = trim($_POST["password"]);


if (isset($_POST['username']) && isset($_POST['password'])) {

    $username = trim($_POST['username']);
    $password = trim($_POST['password']);



    //     if ($username == "admin" && $password == "admin123") {
    //         $_SESSION["admin_logged_in"] = true;
    //         $_SESSION["admin_name"] = "Admin";
    //         header("Location: dashboard.php");
    //         exit();
    //     } else {
    //         $error = "Invalid username or password";
    //     }

    $sql = "SELECT * FROM admins WHERE username = ?";
    $stmt = mysqli_prepare($conn, $sql);

    mysqli_stmt_bind_param($stmt, "s", $username);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($admin = mysqli_fetch_assoc($result)) {

        if (password_verify($password, $admin['password'])) {

            $_SESSION["admin_logged_in"] = true;
            $_SESSION["admin_name"] = $admin['username'];

            header("Location: dashboard.php");
            exit();
        } else {
             $error = "Invalid password";
            // echo "invalid password";

        }
    } else {
        $error = "Username not found";
    }
}
?>

<!-- <!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>



    </style>
</head>

<body class="bg-light">

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height:100vh;">
        <div class="col-md-4">
            <div class="card shadow p-4">
                <h3 class="text-center mb-4">Admin Login</h3>

                <?php if ($error != "") { ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php } ?>

                <form method="POST">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-dark w-100">Login</button>
                </form>

                <p class="text-center mt-3 mb-0">
                    Username: <b>admin</b><br>
                    Password: <b>admin123</b>
                </p>
            </div>
        </div>
    </div>
</div>

</body>
</html> -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    <style> </style>
    <style>
        /* body {
            margin: 32px;
            padding: 0;

            min-height: 100vh;

            background:url("images/image1.png"); 
    background-size:cover;
    background-color: #a000ff;
            background-position: center;
            background-repeat: no-repeat;

            display: flex;
            justify-content: center;
            align-items: center;

            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {

            width: 450px;

            background: rgba(255, 255, 255, .95);

            border-radius: 30px;

            padding: 50px;

            box-shadow: 0 15px 40px rgba(233, 30, 99, .20);

            backdrop-filter: blur(8px);
            text-align: center;
            margin-bottom: ;
        } */

        /* .login-title {
            text-align: center;
            font-size: 42px;
            font-weight: 800;

            background: linear-gradient(135deg,
                    #ff2d95,
                    #7b2cff);

            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;

            margin-bottom: 25px;
        } */

        /* .form-control {
            height: 50px;
            border-radius: 12px;
        }

        .login-btn {
            background: linear-gradient(90deg,
                    #ff2d95,
                    #7b2cff);

            border: none;
            color: white;

            height: 52px;

            border-radius: 50px;

            font-size: 18px;
            font-weight: 700;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            transition: .3s;
        }

        .credentials {
            text-align: center;
            margin-top: 20px;
            font-size: 18px;
        }

        .credentials b {
            color: #a000ff;
        } */

        /* .container{
     background:url("images/image1.png");
    background-size:cover; 
        } */




        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;

            background: url("images/image2.png");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            font-family: 'Segoe UI', sans-serif;
        }

            .error-box{
            background:#ffe5e5;
            color:red;
            padding:10px;
            border-radius:5px;
            margin-bottom:15px;
            text-align:center;
            font-weight:bold;
        }
        .overlay {
            width: 100%;
            min-height: 100vh;

            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        /* BEAUTY SALON HEADING */

        .salon-title {
            font-size: 110px;
            font-family: "Brush Script MT", cursive;

            color: #d6176f;

            text-shadow:
                0 0 10px rgba(255, 255, 255, .8),
                0 0 20px rgba(255, 105, 180, .5);

            margin-bottom: 40px;

            animation: floatText 3s infinite ease-in-out;
        }

        @keyframes floatText {
            0% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-8px);
            }

            100% {
                transform: translateY(0);
            }
        }

        /* LOGIN CARD */

        .login-card {

            width: 460px;

            background: rgba(255, 255, 255, .93);

            border-radius: 30px;

            padding: 40px;

            backdrop-filter: blur(10px);

            box-shadow:
                0 20px 50px rgba(233, 30, 99, .15);
        }

        .logo {
            text-align: center;
            font-size: 55px;
        }

        .login-card h2 {

            text-align: center;

            margin-bottom: 30px;

            background: linear-gradient(90deg,
                    #ff2d95,
                    #7b2cff);

            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;

            font-size: 42px;
        }

        /* INPUTS */

        .input-group {
            margin-bottom: 20px;
        }

        .input-group input {

            width: 100%;
            height: 55px;

            border: 1px solid #ddd;

            border-radius: 12px;

            padding-left: 15px;

            font-size: 16px;
        }

        /* BUTTON */

        .login-btn {

            width: 100%;

            border: none;

            height: 55px;

            border-radius: 50px;

            color: white;

            font-size: 18px;

            font-weight: 700;

            cursor: pointer;

            background: linear-gradient(90deg,
                    #ff2d95,
                    #7b2cff);
        }

        .login-btn:hover {
            transform: translateY(-2px);
        }

        /* LOGIN INFO */

        .credentials {

            text-align: center;

            margin-top: 20px;

            font-size: 18px;
        }

        .credentials b {
            color: #a000ff;
        }
    </style>
</head>


<body>

    <!-- <div class="login-card">

            <h2 class="login-title">Admin Login</h2>

            <?php if ($error != "") { ?>
                <div class="alert alert-danger">
                    <?php echo $error; ?>
                </div>
            <?php } ?>

            <form method="POST">

                <div class="mb-3">
                    <label class="mb-2">Username</label>
                    <input type="text"
                        name="username"
                        class="form-control"
                        required>
                </div>

                <div class="mb-3">
                    <label class="mb-2">Password</label>
                    <input type="password"
                        name="password"
                        class="form-control"
                        required>
                </div>

                <button type="submit"
                    class="btn login-btn w-100">
                    Login
                </button>

            </form>

            <div class="credentials">
                Username: <b>admin</b><br>
                Password: <b>admin123</b>
            </div>

        </div>
    -->







    <div class="overlay">

        <h1 class="salon-title">Beauty Salon</h1>

        <div class="login-card">

            <div class="logo">👑</div>

            <h2>Admin Login</h2>
             <?php if(!empty($error)) { ?>
        <div class="error-box">
            <?php echo $error; ?>
        </div>
    <?php } ?>

            <form method="POST">

                <div class="input-group">
                    <input type="text" name="username" placeholder="Enter username" required>
                </div>

                <!-- <div class="input-group">
                    <input type="email" name="email" placeholder="Email Id" required>
                </div> -->
                <div class="input-group">
                    <input type="password" name="password" placeholder="Enter password" required>
                </div>

                <button class="login-btn" type="submit">
                    Login
                </button>

            </form>

            <div class="credentials">
                Username: <b>admin</b><br>
                Password: <b>admin123</b>
            </div>

        </div>

    </div>

</body>