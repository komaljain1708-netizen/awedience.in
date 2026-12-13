<?php
include('includes/connect.php');

$user_q = mysqli_query($dbc, "SELECT name, email, last_login, last_activity,
    login_count FROM sign_up ORDER BY last_activity DESC");

// $user = mysqli_fetch_assoc($user_q);

// print_r($user);
// if(!$user){
//     header('Location: apps-user-contacts.php');
//     exit;
// }


include('partials/html.php');
?>

<head>
    <?php $title = "User Activity"; include('partials/title-meta.php'); ?>
    <?php include('partials/head-css.php'); ?>
</head>

<body>
    <div class="wrapper">
        <?php $title = "User Activity"; include('partials/menu.php'); ?>

        <div class="page-content">
            <div class="page-container">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <div>
                                        <h4 class="card-title mb-0">User Activity</h4>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="mt-4">
                                        <h5>Recent Logins</h5>
                                        <div class="table-responsive">
                                            <table class="table table-striped">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Name</th>
                                                        <th>Email</th>
                                                        <th>Last Login</th>
                                                        <th>Last Activity</th>
                                                        <th>Login Count</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php if(mysqli_num_rows($user_q) > 0){ $i = 1; while($fav = mysqli_fetch_assoc($user_q)){ ?>
                                                    <tr>
                                                        <td><?php echo $i++; ?></td>
                                                        <td><?php echo htmlspecialchars($fav['Name']); ?></td>
                                                        <td><?php echo htmlspecialchars($fav['Email']); ?></td>
                                                        <td><?php echo htmlspecialchars($fav['last_login']); ?></td>
                                                        <td><?php echo htmlspecialchars($fav['last_activity']); ?></td>
                                                        <td><?php echo htmlspecialchars($fav['login_count']); ?></td>
                                                    </tr>
                                                    <?php } } ?>
                                                    
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php include('partials/footer.php'); ?>
        </div>
    </div>
    <?php include('partials/customizer.php'); ?>
    <?php include('partials/footer-scripts.php'); ?>
</body>
</html>