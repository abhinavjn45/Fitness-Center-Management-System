<?php 
    require_once '../../config.php';

    if (isset($_GET['member_unique_id'])) {
        $member_unique_id = $_GET['member_unique_id'];

        $check_actual_member = "SELECT * FROM members WHERE member_unique_id = '$member_unique_id'";
        $run_actual_member = mysqli_query($con, $check_actual_member);
        $count_actual_member = mysqli_num_rows($run_actual_member);
            if ($count_actual_member <= 0) {
                header('Location: http://localhost/fitlads/members/all-members/');
                exit;
            } else {
                $row_actual_member = mysqli_fetch_array($run_actual_member);
                    $guardian_email = $row_actual_member['guardian_email'];
                    $member_fullname = $row_actual_member['member_fullname'];
                    $membership_end_date = $row_actual_member['membership_end_date'];
                    $membership_end_email = date('d M, Y', strtotime($membership_end_date));
                    $last_date = date('d M, Y', strtotime($membership_end_date . ' +3 days'));

                    $membership_program = $row_actual_member['member_program'];
                        $get_program_details = "SELECT * FROM programs WHERE program_id = '$membership_program'";
                        $run_program_details = mysqli_query($con, $get_program_details);
                        $row_program_details = mysqli_fetch_array($run_program_details);
                            $program_name = $row_program_details['program_name'];
                            $program_fees = $row_program_details['program_fees'];

                    $now = date('Y-m-d H:i:s');

                    $check_date = new DateTime($membership_end_date);
                    $today = new DateTime();

                    $interval = $today->diff($check_date);
                    $daysDifference = (int)$interval->format('%R%a');

                    if ($daysDifference >= 0 && $daysDifference <= 3) {
                        $new_membership_status = 2; //Pending Status
                    } elseif ($daysDifference < 0 && $daysDifference >= -3) {
                        $new_membership_status = 2; //Pending Status
                    } elseif ($daysDifference < -3) {
                        $new_membership_status = 0; //Inactive Status
                    } else {
                        $new_membership_status = 1; //Active Status
                    }

                    if ($new_membership_status == 2) {
                        // Send Pending Status Email
                        require_once '../../mail-templates/pending_status.php';
                    }

                    if ($new_membership_status == 0) {
                        // Send Expired Status Email
                        require_once '../../mail-templates/expired_status.php';
                    }

                    $update_membership_status = "UPDATE members SET membership_status = '$new_membership_status', member_updated_on = '$now' WHERE member_unique_id = '$member_unique_id'";
                        if ($run_update_membership_status = mysqli_query($con, $update_membership_status)) {
                            header('Location: http://localhost/fitlads/members/all-members/');
                            exit;
                        } else {
                            echo "<script>alert('Oops! Some Error Occurred, Please try Again!')</script>";
                            header('Location: http://localhost/fitlads/members/all-members/');
                            exit;
                        }
            }
    } else {
        $check_all_members = "SELECT * FROM members WHERE member_is_deleted = '0'";
        $run_check_all_members = mysqli_query($con, $check_all_members);
        $count_check_all_members = mysqli_num_rows($run_check_all_members);
            if ($count_check_all_members <= 0) {
                header('Location: http://localhost/fitlads/members/all-members/');
                exit;
            } else {
                while ($row_check_all_members = mysqli_fetch_array($run_check_all_members)) {
                    $guardian_email = $row_actual_member['guardian_email'];
                    $member_fullname = $row_actual_member['member_fullname'];
                    $this_member_unique_id = $row_check_all_members['member_unique_id'];
                    $this_membership_end_date = $row_actual_member['membership_end_date'];
                    $membership_end_email = date('d M, Y', strtotime($this_membership_end_date));
                    $last_date = date('d M, Y', strtotime($this_membership_end_date . ' +3 days'));
                    $this_now = date('Y-m-d H:i:s');

                    $this_check_date = new DateTime($this_membership_end_date);
                    $this_today = new DateTime();

                    $this_interval = $this_today->diff($this_check_date);
                    $this_daysDifference = (int)$this_interval->format('%R%a');

                    if ($this_daysDifference >= 0 && $this_daysDifference <= 3) {
                        $this_new_membership_status = 2; //Pending Status
                    } elseif ($this_daysDifference < 0 && $this_daysDifference >= -3) {
                        $this_new_membership_status = 2; //Pending Status
                    } elseif ($this_daysDifference < -3) {
                        $this_new_membership_status = 0; //Inactive Status
                    } else {
                        $this_new_membership_status = 1; //Active Status
                    }

                    if ($this_new_membership_status == 2) {
                        // Send Pending Status Email
                        require_once '../../mail-templates/pending_status.php';
                    }

                    if ($this_new_membership_status == 0) {
                        // Send Expired Status Email
                        require_once '../../mail-templates/expired_status.php';
                    }

                    $this_update_membership_status = "UPDATE members SET membership_status = '$this_new_membership_status', member_updated_on = '$this_now' WHERE member_unique_id = '$this_member_unique_id'";
                        if ($this_run_update_membership_status = mysqli_query($con, $this_update_membership_status)) {
                            header('Location: http://localhost/fitlads/members/all-members/');
                            exit;
                        } else {
                            echo "<script>alert('Oops! Some Error Occurred, Please try Again!')</script>";
                            header('Location: http://localhost/fitlads/members/all-members/');
                            exit;
                        }
                }
            }
    }
?>