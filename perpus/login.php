<?php
   include "koneksi.php";
   session_start();
  

   if($_SERVER['REQUEST_METHOD'] == 'POST'){
       $email = $_POST['email'];
       $password = $_POST['password'];
       $query = mysqli_query ($conn, "SELECT*from user WHERE email='$email' AND password='$password'");
       $query1 = mysqli_query ($conn, "SELECT*from anggota WHERE email='$email' AND password='$password'");

    if(mysqli_num_rows($query) >0 ){
        $data=mysqli_fetch_assoc($query);
        $_SESSION['login']=true;
        $_SESSION['Email']=$data['Email'];
        $_SESSION['Password']=$data['Password'];
        $_SESSION['Role']=$data['Role'];

        if($_SESSION['Role'] == 'Admin'){
            header("location: Admin/index.php");
            exit();
        } elseif($_SESSION['Role'] == 'Petugas'){
            header("location: Petugas/index.php");
            exit(); 
        }else{

        header("location: index.php");
        exit();
        }
    }



    else if(mysqli_num_rows ($query1) > 0 ){
        $DATA = mysqli_fetch_assoc ($query1);
        $_SESSION['login']=true;
        $_SESSION['Email']=$data1['Email'];
        $_SESSION['Password']=$data1['Password'];
        $_SESSION['Role']=$data1['Role'];
        header("location:  index.php");
        exit();
       }

       else{
           echo "<script>alert('Email&Password salah')</script>";
       }
   }
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Login - SB Admin</title>
        <link href="css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Login</h3></div>
                                    <div class="card-body">
                                        <form action="login.php" method='post'>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputEmail" type="email" name="email" placeholder="Email Address"/>
                                                <label for="inputEmail">Email Address</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputPassword" type="password" name="password" placeholder="Password" />
                                                <label for="inputPassword">Password</label>
                                            </div>
                                            <div class="form-check mb-3">
                                                <input class="form-check-input" id="inputRememberPassword" type="checkbox" value="" />
                                                <label class="form-check-label" for="inputRememberPassword">Remember Password</label>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <a class="small" href="password.php">Forgot Password?</a>
                                                <input type="submit" value="Login" class="btn btn-primary">
                                                <input type="reset" value="Reset" class="btn btn-danger">
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3">
                                        <div class="small"><a href="register.php">Need an account? Sign up!</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <div id="layoutAuthentication_footer">
                <footer class="py-4 bg-light mt-auto">
                    <div class="container-fluid px-4">
                        <div class="d-flex align-items-center justify-content-between small">
                            <div class="text-muted">Copyright &copy; Your Website 2023</div>
                            <div>
                                <a href="#">Privacy Policy</a>
                                &middot;
                                <a href="#">Terms &amp; Conditions</a>
                            </div>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
    </body>
</html>

