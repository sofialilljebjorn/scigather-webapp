<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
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
                    <a class="dropdown-item" href="homepage.html">Home</a>
                    <a class="dropdown-item" href="location.html">Location</a>
                    <a class="dropdown-item" href="other_information.html">Other Information</a>
                    <a class="dropdown-item" href="info_request.html">Information Request</a>
                    <a class="dropdown-item" href="article_list.html">Articles</a>
                    <a class="dropdown-item" href="program.html">Program</a>
                    <a class="dropdown-item" href="tracks.html">Tracks</a>
                    <a class="dropdown-item" href="login.html">Login</a>
                    <a class="dropdown-item" href="logout.php">Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <h3>Register Now</h3>
                <form action="do_register.php" method="post">
                    <label for="user" style="display: block;">Username:</label>
                    <input type="text" name="user" id="" placeholder="Your username">
                    <br>
                    <label for="pass" style="display: block;">Password:</label>
                    <input type="password" name="pass" id="" placeholder="Your password">
                    <br>
                    <label for="email" style="display: block;">Email:</label>
                    <input type="email" name="email" id="" placeholder="Your email">
                    <br>
                    <button type="submit">Submit</button>
                </form>
            </div>
            <div class="col-sm-6">
                <img src="https://static.vecteezy.com/system/resources/previews/004/141/669/original/no-photo-or-blank-image-icon-loading-images-or-missing-image-mark-image-not-available-or-image-coming-soon-sign-simple-nature-silhouette-in-frame-isolated-illustration-vector.jpg"
                    alt="" style="width: 400px;">
            </div>
        </div>
    </div>

    <footer style="box-shadow: 0 50vh 0 50vh gray; text-align: center; margin-left: 0px;">
        <div class="row">
            <div class="col-sm-12" style="background-color: gray; margin-top: 10px; padding-top: 5px;">
                <h5>[Footer]</h5>
            </div>
        </div>
        <div class="row" style="background-color: gray; padding-top: 5px;">
            <div class="col-sm-6">
                <p>[Contact Info]
                <p>
            </div>
            <div class="col-sm-6">
                <p>[Social Media Links]</p>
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