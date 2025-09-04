<?php
    require_once '../../config.php';

    if (isset($_POST['member_unique_id'])) {
        $member_unique_id = $_POST['member_unique_id'];

        // Fetch the program associated with the member
        $get_program = "SELECT member_program from members WHERE member_unique_id = '$member_unique_id'";
        $run_program = mysqli_query($con, $get_program);
        $row_program = mysqli_fetch_array($run_program);
            $member_program = $row_program['member_program'];
                $get_program_details = "SELECT * FROM programs WHERE program_id = '$member_program'";
                $run_program_details = mysqli_query($con, $get_program_details);
                $row_program_details = mysqli_fetch_array($run_program_details);
                    $program_fees = $row_program_details['program_fees'];

            echo json_encode([
                'program_id' => $member_program,
                'program_fees' => $program_fees
            ]);
    }
?>
