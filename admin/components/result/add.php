<?php
$dbc = mysqli_connect("localhost", "root", "", "enigma")
    or die("Unable to select database");

session_start();

if (!(isset($_SESSION['Aname']))) {
    echo "Unauthorized Access";
    return;
}


$id = $_GET['id'];

$SelSql = "SELECT * FROM `events` WHERE eid=$id";
$res = mysqli_query($dbc, $SelSql);
$r = mysqli_fetch_assoc($res);
if (isset($_POST) & !empty($_POST)) {
    $date = ($_POST['date']);
    $result = ($_POST['result']);
    $market_id = ($_POST['market_id']);
    $month =  date("F", strtotime($date));

   
    $query = "INSERT INTO `result` (date, result, market_id,month) 
    VALUES ('$date', '$result', '$market_id','$month')";
    // $query = "INSERT INTO `result` (date, result, market_id,month) 
	// 	VALUES ('$date', '$result', '$market_id','$month')";

    $res = mysqli_query($dbc, $query);
    if ($res) {
        header('location: ../../result.php');
    } else {
        $fmsg = "Failed to Insert data.";
        print_r($res);
    }
}

$sql = "SELECT eid,name FROM events where status = 1";
$result1 = mysqli_query($dbc,$sql);

if ($result1->num_rows > 0) {
    while($row = $result1->fetch_assoc()) {
        $data[] = array('eid' => $row['eid'], 'name' => $row['name']);


    }
} else {
    $data = array();
}

?>


<!DOCTYPE html>
<html lang="en">

<head>

    <title>Satta | Add Result</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js"
        integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous">
        </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js"
        integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous">
        </script>

    <link rel="stylesheet" href="home.css">
    <link href='https://unpkg.com/boxicons@2.0.7/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="../../home.css">
</head>

<body>
    <div class="sidebar">
        <div class="logo-details">
            <i class='bx bxl-c-plus-plus'></i>
            <span class="logo_name">Satta</span>
        </div>
        <ul class="nav-links">
            <li>
                <a href="/admin-satta/admin/home.php" class="active">
                    <i class='bx bx-grid-alt'></i>
                    <span class="links_name">Dashboard</span>
                </a>
            </li>
            <li>
                <a href="/admin-satta/admin/user.php">
                    <i class='bx bx-box'></i>
                    <span class="links_name">Users</span>
                </a>
            </li>
            <li>
                <a href="/admin-satta/admin/events.php">
                    <i class='bx bx-list-ul'></i>
                    <span class="links_name">Market list</span>
                </a>
            </li>
            <li>
                <a href="/admin-satta/admin/result.php">
                    <i class='bx bx-pie-chart-alt-2'></i>
                    <span class="links_name">Result</span>
                </a>
            </li>
            <!-- <li>
                <a href="#">
                    <i class='bx bx-heart'></i>
                    <span class="links_name">Feedback</span>
                </a>
            </li> -->
            <!-- <li>
                <a href="#">
                    <i class='bx bx-cog'></i>
                    <span class="links_name">Queries</span>
                </a>
            </li> -->
            <li class="log_out">
                <a href="logout.php">
                    <i class='bx bx-log-out'></i>
                    <span class="links_name">Log out</span>
                </a>
            </li>
        </ul>
    </div>

    <section class="home-section">
        <nav>
            <div class="sidebar-button">
                <i class='bx bx-menu sidebarBtn'></i>
                <span class="dashboard">Dashboard</span>
            </div>
            <!-- <div class="search-box">
                <input type="text" placeholder="Search...">
                <i class='bx bx-search'></i>
            </div> -->
            <div class="profile-details">
                <img src="https://t4.ftcdn.net/jpg/00/97/00/09/360_F_97000908_wwH2goIihwrMoeV9QF3BW6HtpsVFaNVM.jpg"
                    alt="profile">
                <span class="admin_name">
                    <?php echo $_SESSION["Aname"] ?>
                </span>
                <i class='bx bx-chevron-down'></i>
            </div>
        </nav>
        <div class="container">

            <?php if (isset($fmsg)) { ?>
                <div class="alert alert-danger" role="alert">
                    <?php echo $fmsg; ?>
                </div>
            <?php } ?>

            <h2 style="padding-top: 120px; margin-left: 20px">Add Result</h2>
            <form method="post" style="margin-left: 20px" enctype="multipart/form-data">
             <div class="form-group">
                    <label>Date</label>
                    <input type="date" class="form-control" name="date" value="<?php echo date('Y-m-d'); ?>" />
            </div>
            <div class="form-group">
                    <label>Select Market</label>
                    <input type="hidden" class="form-control" name="market_id" value="<?php echo $r['eid']; ?>" required />

                    <input type="text" class="form-control" name="name" value="<?php echo $r['name']; ?>" required />
                    <!-- <select id="yourSelectBox" name="market_id"  class="form-control">
                        <?php
                        foreach ($data as $value) {
                            echo "<option value='{$value['eid']}'>{$value['name']}</option>";
                        }
                        ?>
                    </select> -->
                    <!-- <select name="market_id" class="form-control">
                        <option value="1">MILAN NIGHT</option>
                        <option value="2">RAJDHANI NIGHT</option>
                    </select>            -->
                
            </div>
            <div class="form-group">
                    <label>Result</label>
                    <input type="text" class="form-control" name="result" value="" required />
                </div>

                <input  onclick="print()" type="submit" class="btn btn-primary" value="Add Result" />
            </form>
        </div>

        <?php include_once('../../templates/footer.php') ?>



</body>

</html>



<script>
function print() {
  var [h, m] = document.getElementById('time').value.split(":");
  console.log((h % 12 ? h % 12 : 12) + ":" + m, h >= 12 ? 'PM' : 'AM');
}
</script>