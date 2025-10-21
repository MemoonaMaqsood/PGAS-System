<?php
$hideTopNav = true; // Hide navbar only, not layout
include "include/header.php";
include "include/connection.php";


?>

<body class="h-100">
    <div id="preloader">
        <div class="loader"></div>
    </div>
    <div class="login-bg h-100">
        <div class="container h-100">
            <div class="row justify-content-center h-100">
                <div class="col-md-5">
                    <div class="form-input-content">
                        <div class="card card-login">
                            <div class="card-header">
                                <div class="nav-header position-relative  text-center w-100">
                                    <div class="brand-logo">
                                        <a href="index.html">
                                            <b class="logo-abbr">Login Your Account</b>
                                            <span class="brand-title"><b>PGAS</b></span>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="card-body">
                                <form action="sign-in.php" method="POST">
                                    <div class="form-group mb-4">
                                        <input type="text" name="username" class="form-control rounded-0 bg-transparent" placeholder="Username">
                                    </div>
                                    <div class="form-group mb-4">
                                        <input type="password" name="password" class="form-control rounded-0 bg-transparent" placeholder="Password">
                                    </div>
                                    <!-- <button class="btn btn-primary btn-block border-0" type="submit">Login</button> -->
                                      <button class="btn-primary btn-lg btn-block border-0" type="submit">Login</button>
                                </form>
                            </div>
                            <div class="card-footer text-center border-0 pt-0">
                                <p class="mb-1">Don't have an account?</p></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- #/ container -->
    <!-- Common JS -->
    <script src="../../assets/plugins/common/common.min.js"></script>
    <!-- Custom script -->
    <script src="../js/custom.min.js"></script>
    <script src="../js/settings.js"></script>
    <script src="../js/quixnav.js"></script>
</body>


</html>