<?php

    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->SetMargins(10, 10, 10);
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(false);

    $pdf->SetFont('Times', 'B', '24');
    $pdf->SetTextColor(0, 0, 0);

    $pdf->Cell(190, 10, 'Copy of your Registration Form', 0, 1, 'C');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->MultiCell(190, 7, 'Note: This Document only serves as a Reference to the Details Filled in the Original Registration Form, and it does not have any legal significance.', 'B', 'J');

    $pdf->SetFont('Times', 'B', '20');
    $pdf->Cell(190, 12, 'Member Details', 0, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Full Name:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $member_fullname, 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Gender:', 'LB', 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $member_gender, 'LBR', 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Date of Birth:', 'LB', 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $member_dob_reg_form, 'LBR', 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Current School:', 'LB', 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $member_current_school, 'LBR', 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Current Class:', 'LB', 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $member_current_class, 'LBR', 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Currently Involved in any Sports Activity:', 'LB', 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $member_current_sports, 'LBR', 1, 'L');

    if ($pdf->GetStringWidth($member_permanent_address) > 110) {
        $pdf->SetFont('Times', 'B', '12');
        $pdf->Cell(80, 12, 'Permanent Address:', 'LB', 0, 'L');
        $pdf->SetFont('Times', '', '12');
        $pdf->MultiCell(110, 6, $member_permanent_address, 'LBR', 'L');
    } else {
        $pdf->SetFont('Times', 'B', '12');
        $pdf->Cell(80, 10, 'Permanent Address:', 'LB', 0, 'L');
        $pdf->SetFont('Times', '', '12');
        $pdf->Cell(110, 10, $member_permanent_address, 'LBR', 1, 'L');
    }

    $pdf->Cell(190, 6, '', 'B', 1, 'C');

    $pdf->SetFont('Times', 'B', '20');
    $pdf->Cell(190, 12, 'Guardian Details', 0, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Full Name:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $guardian_fullname, 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Email Address:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $guardian_email, 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Phone Number:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $guardian_phone, 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Legal Relation with Member:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $relation_with_member, 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Occupation:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $guardian_occupation, 1, 1, 'L');

    if ($pdf->GetStringWidth($guardian_permanent_address) > 110) {
        $pdf->SetFont('Times', 'B', '12');
        $pdf->Cell(80, 12, 'Permanent Address:', 'LB', 0, 'L');
        $pdf->SetFont('Times', '', '12');
        $pdf->MultiCell(110, 6, $guardian_permanent_address, 'LBR', 'L');
    } else {
        $pdf->SetFont('Times', 'B', '12');
        $pdf->Cell(80, 10, 'Permanent Address:', 'LB', 0, 'L');
        $pdf->SetFont('Times', '', '12');
        $pdf->Cell(110, 10, $guardian_permanent_address, 'LBR', 1, 'L');
    }
    
    $pdf->Cell(190, 6, '', 'B', 1, 'C');

    $pdf->SetFont('Times', 'B', '20');
    $pdf->Cell(190, 12, 'Emergency Contact Details', 0, 1, 'L');
    $pdf->SetFont('Times', 'B', '16');
    $pdf->Cell(190, 10, 'Emergency Contact Details 1', 0, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Full Name:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $emergency_1_fullname, 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Phone Number:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $emergency_1_phone, 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Relation with Member:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $emergency_1_relation_with_member, 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '16');
    $pdf->Cell(190, 10, 'Emergency Contact Details 2', 0, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Full Name:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $emergency_2_fullname, 1, 1, 'L');

    $pdf->SetAutoPageBreak(287, 10);

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Phone Number:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $emergency_2_phone, 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Relation with Member:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $emergency_2_relation_with_member, 1, 1, 'L');
    
    $pdf->Cell(190, 6, '', 'B', 1, 'C');

    $pdf->SetFont('Times', 'B', '20');
    $pdf->Cell(190, 12, 'Medical Details', 0, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Initial Weight:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $member_weight . 'kg', 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Initial Height:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $member_height . 'cm', 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Allergies (if any):', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $member_allergies, 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Existing Health Issues (if any):', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $member_existing_health_issues, 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Physical Limitations (if any):', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $member_physical_limitations, 1, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Medication Currently Taking (if any):', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $member_current_medications, 1, 1, 'L');

    
    
    $pdf->Cell(190, 6, '', 'B', 1, 'C');

    $pdf->SetFont('Times', 'B', '20');
    $pdf->Cell(190, 12, 'Membership Details', 0, 1, 'L');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(80, 10, 'Membership Program:', 1, 0, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 10, $selected_program_name, 1, 1, 'L');

    $registration_form_name = $new_member_unique_id . "_registration_form.pdf";

    $pdf->Output('F', '../../images/registration-forms/' . $registration_form_name);
?>