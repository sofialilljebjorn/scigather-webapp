<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Location</title>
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
                <button class="btn btn-secondary" type="button" id="dropdownMenuButton" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" href="homepage.php">Home</a>
                    <a class="dropdown-item" href="#">Location</a>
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

    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <h3>Welcome to SCIGATHER</h3>
                <br>
                <p>Where can you find us?</p>
                <p>Street:  Avenida República 61</p>
                <p>City:  Lisboa</p>
                <p>Country:  Portugal</p>
                <p>Postal Code:  1050-190</p>
            </div>
            <div class="col-sm-6">
                <!-- Embed Google Maps using iframe -->
                <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3870.697977704709!2d-122.084338384739!3d37.42199967981233!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x80858083fc8b37b7%3A0x18756f5a4cc7fb2b!2sGolden%20Gate%20Bridge!5e0!3m2!1sen!2sus!4v1623813722452!5m2!1sen!2sus" width="100%" height="400" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </div>

    <footer style="box-shadow: 0 50vh 0 50vh gray; text-align: center; margin-left: 0px;">
        <div class="row">
            <div class="col-sm-12" style="background-color: gray; margin-top: 10px; padding-top: 5px;">
            </div>
        </div>
        <div class="row" style="background-color: gray; padding-top: 5px;">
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