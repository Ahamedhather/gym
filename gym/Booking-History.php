<?php 
session_start();
error_reporting(0);
require_once('include/config.php');
if(strlen($_SESSION["uid"])==0) {   
    header('location:login.php');
} else {
    $uid = $_SESSION['uid'];

    // Handle Review Submission
    if (isset($_POST['submit_review'])) {
        $booking_id = $_POST['booking_id'];
        $user_id = $_POST['user_id'];
        $review_text = $_POST['review_text'];
        $rating = $_POST['rating'];

        $sql = "INSERT INTO tblreviews (booking_id, user_id, review_text, rating) 
                VALUES (:booking_id, :user_id, :review_text, :rating)";
        $query = $dbh->prepare($sql);
        $query->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $query->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $query->bindParam(':review_text', $review_text, PDO::PARAM_STR);
        $query->bindParam(':rating', $rating, PDO::PARAM_INT);

        if ($query->execute()) {
            echo "<script>alert('Review submitted successfully');</script>";
        } else {
            echo "<script>alert('Failed to submit review');</script>";
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>User | Booking History</title>
    <meta charset="UTF-8">
    <meta name="description" content="Booking History Page">
    <meta name="keywords" content="booking, history, travel">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/bootstrap.min.css"/>
    <link rel="stylesheet" href="css/style.css"/>
</head>
<body>
    <!-- Header Section -->
    <?php include 'include/header.php'; ?>

    <!-- Page Top Section -->
    <section class="page-top-section set-bg" data-setbg="img/page-top-bg.jpg">
        <div class="container">
            <div class="row">
                <div class="col-lg-7 m-auto text-white">
                    <h2>Booking History</h2>
                </div>
            </div>
        </div>
    </section>

    <!-- Booking History Section -->
    <section class="contact-page-section spad overflow-hidden">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>Sr.No</th>
                                <th>Booking Date</th>
                                <th>Title</th>
                                <th>Package Duration</th>
                                <th>Price</th>
                                <th>Description</th>
                                <th>Category</th>
                                <th>Package Name</th>
                                <th>Action</th>
                                <!-- <th>Submit Review </th>
                                <th>Reviews</th> -->
                            </tr>
                        </thead>
                        <?php
                        $sql = "SELECT t1.id as bookingid, t1.booking_date as bookingdate, 
                                    t2.titlename as title, t2.PackageDuratiobn as PackageDuratiobn, 
                                    t2.Price as Price, t2.Description as Description, 
                                    t4.category_name as category_name, t5.PackageName as PackageName
                                FROM tblbooking as t1
                                JOIN tbladdpackage as t2 ON t1.package_id = t2.id
                                JOIN tblcategory as t4 ON t2.category = t4.id
                                JOIN tblpackage as t5 ON t2.PackageType = t5.id
                                WHERE t1.userid = :uid";
                        $query = $dbh->prepare($sql);
                        $query->bindParam(':uid', $uid, PDO::PARAM_STR);
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        $cnt = 1;
                        if ($query->rowCount() > 0) {
                            foreach ($results as $result) {
                        ?>
                        <tbody>
                            <tr>
                                <td><?php echo($cnt); ?></td>
                                <td><?php echo htmlentities($result->bookingdate); ?></td>
                                <td><?php echo htmlentities($result->title); ?></td>
                                <td><?php echo htmlentities($result->PackageDuratiobn); ?></td>
                                <td><?php echo htmlentities($result->Price); ?></td>
                                <td><?php echo htmlentities($result->Description); ?></td>
                                <td><?php echo htmlentities($result->category_name); ?></td>
                                <td><?php echo htmlentities($result->PackageName); ?></td>
                                <td><a href="booking-details.php?bookingid=<?php echo htmlentities($result->bookingid); ?>"><button class="btn btn-primary" type="button">View</button></a></td>
                               
                            </tr>
                        <?php $cnt++; } } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer Section -->
    <?php include 'include/footer.php'; ?>
</body>
</html>
<?php } ?>
