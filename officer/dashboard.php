<?php
include("../includes/auth_check.php");
include("../config/database.php");
include("../includes/header.php");
include("../includes/layout_start.php");

$officer_id = $_SESSION['user_id'];

/*
-----------------------------------
GET ASSIGNED UNIT
-----------------------------------
*/
$q = mysqli_query($conn, "
SELECT assigned_unit_id FROM officers WHERE id='$officer_id'
");

$officer = mysqli_fetch_assoc($q);
$unit_id = $officer['assigned_unit_id'];

/*
-----------------------------------
FILTER STATUS
-----------------------------------
*/
$status_filter = isset($_GET['status']) ? $_GET['status'] : "Pending";

/*
-----------------------------------
GET REQUESTS
-----------------------------------
*/
$sql = "
SELECT cr.*, s.full_name, s.matric_number
FROM clearance_requests cr
JOIN students s ON s.id = cr.student_id
WHERE cr.clearance_unit_id='$unit_id'
AND cr.status='$status_filter'
ORDER BY cr.id DESC
";

$result = mysqli_query($conn, $sql);
?>

<div class="page-content">

    <h2>Officer Dashboard</h2>

    <!-- FILTER -->
    <div style="text-align:center; margin-bottom:20px;">
        <a href="?status=Pending" class="btn">Pending</a>
        <a href="?status=Approved" class="btn" style="background:#28a745;">Approved</a>
        <a href="?status=Rejected" class="btn" style="background:#dc3545;">Rejected</a>
    </div>

    <?php if(mysqli_num_rows($result) == 0){ ?>
        <p style="text-align:center;">No <?= $status_filter ?> requests found.</p>
    <?php } ?>

    <div class="cards">

    <?php while($row = mysqli_fetch_assoc($result)) { ?>

        <div class="form-card">

            <h3><?= htmlspecialchars($row['full_name']) ?></h3>
            <p><?= htmlspecialchars($row['matric_number']) ?></p>

            <!-- STATUS -->
            <p>
                Status:
                <span style="
                    padding:5px 10px;
                    border-radius:6px;
                    color:white;
                    background:
                    <?= $row['status']=='Approved' ? '#28a745' :
                       ($row['status']=='Rejected' ? '#dc3545' : '#241965') ?>
                ">
                    <?= $row['status'] ?>
                </span>
            </p>

            <!-- VIEW BUTTON (SAFE) -->
            <?php if(!empty($row['file_path'])) { ?>

                <button type="button"
                    class="btn view-btn"
                    onclick="openModal('<?= htmlspecialchars(basename($row['file_path'])) ?>')">
                    View Document
                </button>

            <?php } else { ?>

                <p style="color:red;">No document uploaded</p>

            <?php } ?>

            <!-- ACTIONS -->
            <?php if($row['status'] == "Pending"){ ?>

                <form method="POST" action="process_decision.php">

                    <input type="hidden" name="request_id" value="<?= $row['id'] ?>">

                    <textarea name="remarks" placeholder="Enter remarks (optional)"></textarea>

                    <div class="btn-group">

                        <button name="action" value="approve" class="btn approve-btn">
                            Approve
                        </button>

                        <button name="action" value="reject" class="btn reject-btn">
                            Reject
                        </button>

                    </div>

                </form>

            <?php } else { ?>

                <p><b>Remarks:</b> <?= htmlspecialchars($row['remarks']) ?></p>

            <?php } ?>

        </div>

    <?php } ?>

    </div>

</div>

<?php include("../includes/layout_end.php"); ?>