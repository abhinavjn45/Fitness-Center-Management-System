<?php
    require_once '../../config.php';

    if (isset($_POST['program_id'])) {
        $program_id = $_POST['program_id'];

        // Fetch the program associated with the id
        $get_program_details = "SELECT * from programs WHERE program_id = '$program_id'";
        $run_program_details = mysqli_query($con, $get_program_details);
        $row_program_details = mysqli_fetch_array($run_program_details);
            $program_fees = $row_program_details['program_fees'];

            echo json_encode([
                'program_fees' => $program_fees
            ]);
    }
?>
