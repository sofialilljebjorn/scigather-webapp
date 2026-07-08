<?php
include "inc\autentica.inc.php";
require_once 'inc\config.inc.php';

$idarticle = $_GET['id'];

# sql to select records
$sql = "SELECT * FROM articles WHERE id = $idarticle";

# run the query in the database server
$result = mysqli_query($link, $sql);

?>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Article Details</title>
    <link rel="stylesheet" href="template.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/css/bootstrap.min.css"
        integrity="sha384-Vkoo8x4CGsO3+Hhxv8T/Q5PaXtkKtu6ug5TOeNV6gBiFeWPGFN9MuhOf23Q9Ifjh" crossorigin="anonymous" />
    
</head>

<body>

    <nav class="navbar navbar-light">
        <div class="d-flex align-items-center w-100 justify-content-between">
            <a class="navbar-brand" href="#" style="margin-left: 5px;">
                <img src="media/logo.png" alt="Logo" style="width: 70px; height: 70px;">
            </a>
            <div style="float: inline-end; margin-right: 5px; position: relative;">
                <button class="btn btn-secondary" type="button" id="dropdownMenuButton" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="dropdownMenuButton">
                    <a class="dropdown-item" href="homepage.php">Home</a>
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

    <div class="container">
        <div class="row">
            <div class="col-sm-8">
                <?php
                    while($row = mysqli_fetch_assoc($result)) {
                        $id = $row["id"];
                        $track = $row["track"];
                        $title = $row["title"];
                        $description = $row["description"];
                    
                        echo '<div class="row" style="margin-bottom: 10px;">';
                        echo '<img src="https://cdn-icons-png.flaticon.com/512/456/456283.png" alt="" style="display: inline-block; width: 8%;">';
                        echo '<h2 style="display: inline-block; padding-top: 10px; padding-left: 5px;">' . $title . '</h2>';
                        echo '</div>';
                        echo '<div class="row" style="display: block;">';
                        echo '<br>';
                        echo '<p>' . $description . '</p>';
                        echo '</div>';
                    } 
                ?>
            </div>
            <div class="col-sm-4" style="padding-left: 50px;">
                <h2>Question</h2>
                <form action="do_question.php" method="POST">
                    <textarea name="question" id=""></textarea>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($idarticle); ?>">
                    <input type="hidden" name="redirect" value="<?php echo 'article_details.php?id=' . htmlspecialchars($idarticle); ?>">
                    <button type="submit">Send Question</button>
                </form>
                <form action="do_vote.php" method="POST">
                    <div>
                        <h2 style="display: inline-block;">Vote</h2>
                        <input type="checkbox" name="vote" id="" style="display: inline-block;">
                    </div>
                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($idarticle); ?>">
                    <input type="hidden" name="redirect" value="<?php echo 'article_details.php?id=' . htmlspecialchars($idarticle); ?>">
                    <button type="submit">Submit Vote</button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <div class="row">
            <div class="col-sm-12">
                <h5>[Footer]</h5>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-6">
                <p>[Contact Info]</p>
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