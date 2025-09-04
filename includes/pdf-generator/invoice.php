<?php
    $get_last_invoice_number = "SELECT * FROM invoices ORDER BY invoice_id DESC LIMIT 0,1";
    $run_last_invoice_number = mysqli_query($con, $get_last_invoice_number);
    $count_last_invoice_number = mysqli_num_rows($run_last_invoice_number);
        if ($count_last_invoice_number <= 0) {
            $new_invoice_number = "INV" . date('ym') . "0001";
        } else {
            $row_last_invoice_number = mysqli_fetch_array($run_last_invoice_number);
                $last_invoice_number = $row_last_invoice_number['invoice_number'];
                $last_invoice_number_substr = (int) substr($last_invoice_number, -4);
                $formatter_invoice_number = sprintf("%04d", $last_invoice_number_substr);
                $new_invoice_number = "INV" . date('ym') . sprintf("%04d", $formatter_invoice_number+1);
        }

    $pdf = new FPDF('P', 'mm', 'A4');
    $pdf->SetMargins(10, 10, 10);
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(287, 10);

    $pdf->Image('../../images/inv-logo.png', 10, 10, 40, 20, 'PNG');

    $pdf->SetFont('Times', 'B', '48');
    $pdf->SetTextColor(0, 0, 0);

    $pdf->Cell(190, 20, 'INVOICE', 0, 1, 'R');

    $pdf->Cell(190, 5, '', 0, 1, 'C');

    $pdf->SetFontSize(12);
    $pdf->Cell(100, 7, 'FITLADS YOUTH FITNESS CLUB', 0, 0, 'L');

    $pdf->Cell(90, 7, 'INVOICE NO: #' . $new_invoice_number, 0, 1, 'R');

    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(100, 6, 'SAN: 8006550028000124', 0, 0, 'L');
    $pdf->Cell(90, 6, 'Invoice Date: ' . $invoice_date, 0, 1, 'R');
    $pdf->Cell(100, 6, 'Plot No 5, Railway Overbridge Ke Paas Bundi Road', 0, 0, 'l');
    $pdf->Cell(90, 6, '', 0, 1, 'R');
    $pdf->Cell(100, 6, 'Kunhari Kota, Kota North, Ladpura, Kota, 324008', 0, 0, 'l');
    $pdf->Cell(90, 6, '', 0, 1, 'R');

    $pdf->Cell(190, 5, '', 0, 1, 'C');

    $pdf->SetFont('Times', 'B', '14');
    $pdf->Cell(190, 7, 'Bill To:', 0, 1, 'L');
    $pdf->SetFontSize(12);
    $pdf->Cell(190, 7, $new_member_unique_id, 0, 1, 'L');
    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(190, 7, $guardian_fullname, 0, 1, 'L');
    $pdf->Cell(190, 7, $guardian_permanent_address, 0, 1, 'L');

    $pdf->Cell(190, 5, '', 0, 1, 'C');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(110, 10, 'ITEM / PARTICULAR / PROGRAM', 1, 0, 'C');
    $pdf->Cell(25, 10, 'PRICE', 1, 0, 'C');
    $pdf->Cell(30, 10, 'DURATION', 1, 0, 'C');
    $pdf->Cell(25, 10, 'TOTAL', 1, 1, 'C');

    $pdf->SetFont('Times', '', '12');
    $pdf->Cell(110, 8, $selected_program_name . ' (' . date('d-m-y', strtotime($membership_start_date)) . ' to ' . date('d-m-y', strtotime($membership_end_date)) . ')', 'L', 0, 'C');
    $pdf->Cell(25, 8, number_format($selected_program_fees, 2), 'L', 0, 'C');
    $pdf->Cell(30, 8, $membership_duration, 'L', 0, 'C');
    $pdf->Cell(25, 8, number_format($total, 2), 'LR', 1, 'R');

    $pdf->Cell(110, 81, '', 'LB', 0, 'C');
    $pdf->Cell(25, 81, '', 'LB', 0, 'C');
    $pdf->Cell(30, 81, '', 'LB', 0, 'C');
    $pdf->Cell(25, 81, '', 'LBR', 1, 'C');

    $pdf->SetFont('Times', 'B', '12');
    $pdf->Cell(110, 10, 'Additional Notes (if any):', 'L', 0, 'L');
    $pdf->Cell(55, 10, 'Gross Total:', 'LB', 0, 'L');
    $pdf->Cell(25, 10, number_format($total, 2), "LBR", 1, 'R');
    $pdf->Cell(110, 10, '', 'L', 0, 'L');
    $pdf->Cell(55, 10, 'Discount (if any):', 'LB', 0, 'L');
    $pdf->Cell(25, 10, '(-) ' . number_format($discount, 2), 'LBR', 1, 'R');
    $pdf->Cell(110, 10, '', 'L', 0, 'L');
    $pdf->Cell(55, 10, 'Grand Total:', 'LB', 0, 'L');
    $pdf->Cell(25, 10, number_format($total - $discount, 2), "LBR", 1, 'R');
    $pdf->Cell(110, 10, '', 'LB', 0, 'L');
    $pdf->Cell(55, 10, 'Net Total (Round Off):', 'LB', 0, 'L');
    $pdf->Cell(25, 10, number_format(round($total - $discount), 2), 'LBR', 1, 'R');

    $pdf->SetFontSize(10);
    $pdf->Cell(190, 10, 'BANK: BANK OF BARODA | A/C NO:- 46860100004850 | IFSC:- BARB0KUNHAR | BRANCH: KUNHARI, KOTA', "LBR", 1, 'C');

    $pdf->Cell(110, 6, 'Terms & Conditions:', 'L', 0, 'L');
    $pdf->Cell(80, 6, 'For FITLADS YOUTH FITNESS CLUB', 'LR', 1, 'R');

    $pdf->Cell(110, 6, '1. This Invoice is Generated after successful payment & registration.', 'L', 0, 'L');
    $pdf->Cell(80, 6, '', 'LR', 1, 'R');
    $pdf->Cell(110, 6, '2. No amount shall be Refundable in any circumstances.', 'L', 0, 'L');
    $pdf->Cell(80, 6, '', 'LR', 1, 'R');
    $pdf->Cell(110, 6, '3. Subject to Kota Jurisdiction.', 'L', 0, 'L');
    $pdf->Cell(80, 6, '', 'LR', 1, 'R');

    $pdf->Cell(110, 10, '', 'L', 0, 'L');
    $pdf->Cell(80, 10, '', 'LR', 1, 'R');

    $pdf->Cell(110, 6, 'Payment Mode: ' . $payment_mode, 'LB', 0, 'L');
    $pdf->Cell(80, 6, 'Authorised Signatory', 'LBR', 1, 'R');

    

    $invoice_name = $new_invoice_number . ".pdf";

    $pdf->Output('F', '../../images/invoices/' . $invoice_name);
?>