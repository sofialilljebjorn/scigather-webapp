<?php
include_once 'inc/config.inc.php';
?>


<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous" />
        <link rel="stylesheet" href="template.css">
</head>

<body>

    <nav class="navbar navbar-light">
        <div class="d-flex align-items-center w-100 justify-content-between">
            <a class="navbar-brand" href="#" style="margin-left: 5px;">
                <img src="media\logo.png" alt="Logo" style="width: 70px; height: 70px;">
            </a>
            <div style="float: inline-end; margin-right: 5px; position: relative;">
                <button class="btn btn-secondary" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" href="#">Home</a>
                    <a class="dropdown-item" href="location.php">Location</a>
                    <a class="dropdown-item" href="other_information.php">Other Information</a>
                    <a class="dropdown-item" href="info_request.php">Information Request</a>
                    <a class="dropdown-item" href="article_list.php">Articles</a>
                    <a class="dropdown-item" href="program.php">Program</a>
                    <a class="dropdown-item" href="tracks.php">Tracks</a>
                    <a class="dropdown-item" href="login.php">Login</a>
                    <a class="dropdown-item" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container" style="margin-left: 25px;">
        <div class="row">
            <div class="col-sm-12">
                <img src="header.jpg" alt="Scigather" style="width: 100%; margin-bottom: 10px;">
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <h3>Welcome to the Scientific Conference App</h3>
                <p>        </p>
                <p>        </p>
                <p>        </p>
                <p>Welcome to SciGather, your gateway to the latest in scientific exploration and collaboration! Dive into a world where innovation meets discovery at the forefront of cutting-edge research. Whether you're a seasoned scientist, a curious student, or a passionate innovator, SciGather invites you to explore our comprehensive conference website. Discover groundbreaking presentations, engage in insightful discussions, and forge connections that drive the future of science. Join us at SciGather and be part of a global community dedicated to advancing knowledge and shaping the world of tomorrow.</p>
            </div>
        </div>
    </div>

    <footer style="box-shadow: 0 50vh 0 50vh #003366 ; text-align: center; margin-left: 0px;">
        <div class="row">
            <div class="col-sm-12" style="background-color: #003366; margin-top: 10px; padding-top: 5px;">
            </div>
        </div>
        <div class="row" style="background-color: #003366; padding-top: 5px;">
            <div class="col-sm-6">
                <p>+351 XXX XXX </p>
                <p>
            </div>
            <div class="col-sm-6">
                <p>www.facebook/scigather.com</p>
            </div>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js"
        integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js"
        integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo"
        crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js"
        integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6"
        crossorigin="anonymous"></script>

</body>

</html>