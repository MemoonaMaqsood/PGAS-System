<?php
$hideTopNav = true; // Hide navbar only, not layout
include "include/header.php";
include "include/connection.php";


?>

<!DOCTYPE html>
<html lang="en" class="h-100">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
</head>

<body class="h-100">
    <div id="preloader">
        <div class="loader"></div>
    </div>

    <div class="h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100">
                <div class="col-md-5">
                    <div class="form-input-content">
                        <div class="card card-login">
                            <div class="card-header text-center">
                                <div class="nav-header position-relative text-center w-100">
                                    <div class="brand-logo">
                                        <a href="index.html">
                                            <b class="logo-abbr"></b>
                                            <span class="brand-title"><b>PGAS</b></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="insertion.php" method="POST" onsubmit="return valid();">
                                    <div class="form-group mb-4">
                                        <span id="msg"></span>
                                        <input type="text" id="username" name="username" class="form-control rounded-0 bg-transparent" placeholder="Username">
                                    </div>
                                    <div class="form-group mb-4">
                                        <input type="email" name="email" class="form-control rounded-0 bg-transparent" placeholder="Email">
                                    </div>
                                    <div class="form-group mb-4">
                                        <input type="password" name="password" class="form-control rounded-0 bg-transparent" placeholder="Password">
                                    </div>
                                    <div class="form-group mb-4">
                                        <input type="password" name="Confirm_pass" class="form-control rounded-0 bg-transparent" placeholder="Confirm password">
                                    </div>
                                    <div class="form-group ml-3 mb-5">
                                        <input id="checkbox1" name="tream" type="checkbox" checked>
                                        <label class="label-checkbox ml-2 mb-0" for="checkbox1">I accept the <a href="#">Terms and conditions</a></label>
                                    </div>
                                    <button class="btn-primary btn-lg btn-block border-0" type="submit">Register</button>
                                </form>
                            </div>
                            <div class="card-footer text-center border-0 pt-0">
                                <p class="mb-1">Already have an account?</p>
                                <h6><a href="page-login.php">Click me to Log in</a></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- JavaScript Validation Function -->
    <script>
        function valid() {
            var name = document.getElementById('username').value;
            if (name === 'abc' || name === 'xyz') {
                document.getElementById('msg').innerHTML = "<font color='red'>Please enter a proper name...</font>";
                return false;
            }
            return true;
        }
    </script>

    <!-- Common JS -->
    <script src="../../assets/plugins/common/common.min.js"></script>
    <script src="../js/custom.min.js"></script>
    <script src="../js/settings.js"></script>
    <script src="../js/quixnav.js"></script>




    
</body>
</html>
