<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="description" content="Be-one is a clean HTML5/CSS3 template suitable for Business, Corporate, Taxes, Broker, Ad...">

<title>PGAS</title>

<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

<link rel="stylesheet" href="assets/css/magnific-popup.css">
<link rel="stylesheet" href="assets/css/slicknav.min.css">
<link rel="stylesheet" href="assets/css/owl.carousel-2.3.4.min.css">
<link rel="stylesheet" href="assets/css/fontawesome-free-5.12.0.min.css">
<link rel="stylesheet" href="assets/css/bootstrap-4.3.1.min.css">
<link rel="stylesheet" href="assets/css/default.css">
<link rel="stylesheet" href="assets/css/style.css">
<link rel="stylesheet" href="assets/css/responsive.css">
<link rel="stylesheet" href="assets/css/colornip.min.css">
<link id="theme" rel="stylesheet" href="assets/css/theme-colors/theme-default.css">

<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">


<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<link rel="stylesheet" href="assets/css/your_custom_styles.css">

</head>

<body>

<div class="search-overlay"></div>
<div class="modal fade" id="search-modal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="search_results.php" method="GET" class="search-popup-wrapper">
                <input type="search" name="query" id="dynamic-search-input" placeholder="Search categories, rooms, facilities..." class="form-control-lg">
                <button type="submit" class="btn btn-primary search-icon-btn"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>
</div>
<div class="header-area">
    <div class="container-fluid">
        <div class="header-wrapper">
            <div class="row align-items-center">
                <div class="col-lg-3 col-6">
                    <div class="site-logo">
                        <a href="index.php" class="pgas-logo">
                            PGAS
                        </a>
                    </div>
                </div>

                <div class="col-6 d-lg-none static text-right">
                    <div class="show-mobile-menu"></div>
                </div>

                <?php if (!isset($hideTopNav) || !$hideTopNav): ?>
                <div class="col-lg-9 text-right d-none d-lg-block">
                    <style>
                        /* --- Logo Styling --- */
                        .site-logo .pgas-logo {
                            font-family: 'Arial', sans-serif;
                            font-size: 2.5rem;
                            font-weight: bold;
                            color: #007bff;
                            text-decoration: none;
                            letter-spacing: -1px;
                            display: inline-block;
                            padding: 5px 0;
                            position: relative;
                            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
                            transition: all 0.3s ease-in-out;
                        }

                        .site-logo .pgas-logo:hover {
                            color: #0056b3;
                            transform: scale(1.05) translateY(-2px);
                            text-shadow: 3px 3px 6px rgba(0,0,0,0.3);
                        }

                        /* --- Navbar Menu Item Styling --- */
                        .main-menu-divs {
                            display: flex;
                            justify-content: flex-end;
                            align-items: center;
                            gap: 20px;
                            padding: 0;
                            margin: 0;
                        }

                        .menu-item-div {
                            display: flex; /* Changed to flex for better inner content alignment */
                            align-items: center; /* Vertically align content inside */
                        }

                        .menu-item-div a {
                            color: #333;
                            padding: 8px 12px;
                            transition: all 0.3s ease;
                            text-decoration: none;
                            font-weight: 500;
                            display: flex; /* Make anchor a flex container too */
                            align-items: center; /* Align icon and text */
                        }

                        .menu-item-div a:hover,
                        .menu-item-div.active a {
                            background-color: #007bff;
                            color: #fff !important;
                            border-radius: 5px;
                            cursor: pointer;
                            text-decoration: none;
                        }

                        .menu-item-div a i {
                            margin-right: 5px;
                        }

                        /* Styling for the search modal input */
                        .search-popup-wrapper {
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            padding: 20px;
                            background-color: #f8f9fa;
                            border-radius: .5rem;
                        }
                        .search-popup-wrapper input[type="search"] {
                            flex-grow: 1;
                            margin-right: 10px;
                            padding: 10px 15px;
                            border-radius: 5px;
                            border: 1px solid #ced4da;
                            font-size: 1.2rem;
                        }
                        .search-popup-wrapper .search-icon-btn {
                            background-color: #007bff;
                            color: white;
                            border: none;
                            padding: 10px 15px;
                            border-radius: 5px;
                            font-size: 1.2rem;
                            cursor: pointer;
                        }
                        .search-popup-wrapper .search-icon-btn:hover {
                            background-color: #0056b3;
                        }

                        /* jQuery UI Autocomplete styling to make it look good with Bootstrap */
                        .ui-autocomplete {
                            max-height: 250px;
                            overflow-y: auto;
                            overflow-x: hidden;
                            background: #fff;
                            border: 1px solid #ced4da;
                            border-radius: .25rem;
                            box-shadow: 0 0.5rem 1rem rgba(0,0,0,.15);
                            z-index: 1050 !important;
                            list-style: none;
                            padding: 0;
                            margin: 0;
                        }
                        .ui-menu-item {
                            padding: .5rem 1rem;
                            cursor: pointer;
                            font-size: 1rem;
                            color: #495057;
                        }
                        .ui-menu-item:hover,
                        .ui-menu-item.ui-state-focus {
                            background-color: #e9ecef;
                            color: #212529;
                        }
                    </style>
                    <nav class="menu-wrapper">
                        <div class="main-menu-divs" id="mobile-menu-divs">
                            <div class="menu-item-div active">
                                <a href="index.php"><i class="fas fa-home"></i> Home</a>
                            </div>
                            <div class="menu-item-div">
                                <a href="about.php"><i class="fas fa-info-circle"></i> About</a>
                            </div>
                            <div class="menu-item-div">
                                <a href="All%20Rooms.php"><i class="fas fa-bed"></i> Rooms</a>
                            </div>
                            <div class="menu-item-div">
                                <a href="Catagories.php"><i class="fas fa-th-list"></i> Categories</a>
                            </div>
                            <div class="menu-item-div">
                                <a href="all_services.php"><i class="fas fa-concierge-bell"></i> Services</a>
                            </div>
                            <div class="menu-item-div">
                                <a href="contact.php"><i class="fas fa-envelope"></i> Contact Us</a>
                            </div>

                            <div class="menu-item-div">
                                <a href="serach.php" data-toggle="modal" data-target="#search-modal" title="Search"><i class="fas fa-search"></i></a>
                            </div>
                            
                            <?php if (!isset($_SESSION['user_id'])): ?>
                                <div class="menu-item-div">
                                    <a href="register.php" class="btn btn-primary" style="margin-left: 10px; color: white;">
                                        <i class="fas fa-user-plus"></i> Register
                                    </a>
                                </div>
                            <?php else: ?>
                                <div class="menu-item-div" style="color: #444; margin-right: 5px;">
                                    <i class="fas fa-user-circle"></i>
                                    Welcome, <strong><?php echo htmlspecialchars($_SESSION['username']); ?></strong>
                                </div>
                                <div class="menu-item-div">
                                    <a href="logout.php"
                                       class="btn btn-danger btn-sm"
                                       style="margin-left: 10px; padding: 5px 10px; font-size: 14px;">
                                        <i class="fas fa-sign-out-alt"></i> Logout
                                    </a>
                                </div>
                            <?php endif; ?>

                        </div>
                    </nav>
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>


<!-- Search Modal -->


<style>
  /* ===== Search Modal Styling ===== */
#search-modal {
    z-index: 1055;
}

#search-modal .modal-dialog {
    max-width: 500px;
    width: 100%;
    z-index: 1056;
}

#search-modal .modal-content {
    background: #fff;
    border-radius: 15px;
    padding: 30px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
    border: none;
    z-index: 1057;
}

/* Backdrop Fix */
.modal-backdrop {
    z-index: 1050 !important;
}

/* Form Wrapper */
.search-popup-wrapper {
    display: flex;
    align-items: center;
    gap: 15px;
    width: 100%;
}

/* Input Field */
#dynamic-search-input {
    flex: 1;
    padding: 12px 20px;
    font-size: 1.2rem;
    border: 1px solid #ced4da;
    border-radius: 10px;
    transition: all 0.3s ease-in-out;
    position: relative;
    z-index: 1060;
}

/* Input Focus Effect */
#dynamic-search-input:focus {
    border-color: #007bff;
    box-shadow: 0 0 8px rgba(0, 123, 255, 0.2);
    outline: none;
}

/* Search Button */
.search-btn {
    background-color: #007bff;
    color: #fff;
    border: none;
    padding: 12px 18px;
    border-radius: 10px;
    font-size: 1.2rem;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.3s ease;
}

/* Search Button Hover */
.search-btn:hover {
    background-color: #0056b3;
}

/* Icon Adjust */
.search-btn i {
    margin: 0;
}

/* Prevent Body Scroll when Modal Open */
body.modal-open {
    overflow: hidden;
}


    </style>
<!-- Search Modal -->
<div class="modal fade" id="search-modal">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content search-modal-content">
            <form action="search_results.php" method="GET" class="search-popup-wrapper">
                <input type="search" name="query" id="dynamic-search-input" placeholder="Search categories, rooms, facilities...">
                <button type="submit" class="search-btn"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>
</div>



<script src="assets/js/jquery-3.4.1.min.js"></script>
<script src="//code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

    <script src="assets/js/your_custom_scripts.js"></script>


<!-- Autocomplete JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

<script>
$(document).ready(function() {
    $("#dynamic-search-input").autocomplete({
        source: function(request, response) {
            $.ajax({
                url: "autocomplete.php",
                dataType: "json",
                data: { term: request.term },
                success: function(data) {
                    response(data);
                }
            });
        },
        minLength: 1,
    });

    $('#search-modal').on('shown.bs.modal', function () {
        $('#dynamic-search-input').focus();
    });
});
</script>


</body>
</html>