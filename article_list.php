<?php
require_once 'inc/config.inc.php';

$sql = "SELECT * FROM articles";
$result = mysqli_query($link, $sql);
?>

<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Article List</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.3.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="template.css">
    
</head>

<body>

    <nav class="navbar navbar-light">
        <div class="d-flex align-items-center w-100 justify-content-between">
            <a class="navbar-brand" href="#" style="margin-left: 5px;">
                <img src="media/logo.png" alt="Logo" style="width: 70px; height: 70px;">
            </a>
            <div style="float: inline-end; margin-right: 5px; position: relative;">
                <button class="btn btn-secondary" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" href="homepage.php">Home</a>
                    <a class="dropdown-item" href="location.php">Location</a>
                    <a class="dropdown-item" href="other_information.php">Other Information</a>
                    <a class="dropdown-item" href="info_request.php">Information Request</a>
                    <a class="dropdown-item" href="#">Articles</a>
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
            <div class="col-sm-8">
                <h1>Lists</h1>
                <div class="row">
                    <div class="col-sm-12">
                        <ul>
                            <?php
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo '<li style="display: flex; align-items: center; margin-bottom: 15px;">';
                                        echo '<img src="https://cdn-icons-png.flaticon.com/512/456/456283.png" alt="Icon" style="width: 8%;">';
                                        echo '<div style="margin-left: 10px;">';
                                        echo '<p style="margin: 0;">' . $row["track"] . '</p>';
                                        echo '<a href="article_details.php?id=' . $row['id'] . '" style="font-size: 20px; margin: 0; text-decoration: none;">' . $row['title'] . '</a>';
                                        echo '<p style="margin: 0; color: gray;">' . $row['author'] . '</p>';
                                        echo '<p style="margin: 0; color: gray;">' . $row['description'] . '</p>';
                                        echo '</div>';
                                        echo '</li>';
                                        echo '<hr style="border: 1px solid #ccc; margin: 15px 0;">';
                                    }
                                } else {
                                    echo "0 results";
                                }
                                
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="row">
                    <div class="col-sm-12" style="padding-left: 0; margin-bottom: 20px;">
                        <div class="input-group">
                            <input type="search" class="form-control" placeholder="Search" style="width: 200px;">
                            <div class="input-group-append">
                                <button type="button" class="btn btn-secondary">
                                    <i class="bi bi-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <img src=https://www.askscientific.com/wp-content/uploads/2016/03/Full-image.jpg
                        alt="" style="width: 100%;">
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div class="row">
            <div class="col-sm-12">
        
            </div>
        </div>
        <div class="row">
            <div class="col-sm-6">
                <p>+351 XXX XXX</p>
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



