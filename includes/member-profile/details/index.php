<h5 class="card-title">Member Details</h5>
<p class="card-text">All the details of the member is here!</p>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th colspan="4">General Details</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Fullname:</th>
                <td><?php echo $member_fullname; ?></td>
                <th>Unique ID:</th>
                <td style="width: 40%;"><?php echo $member_unique_id; ?></td>
            </tr>
            <tr>
                <th>Gender:</th>
                <td><?php echo $member_gender; ?></td>
                <th>Date of Birth:</th>
                <td><?php echo $member_dob; ?></td>
            </tr>
            <tr>
                <th>Current School:</th>
                <td><?php echo $member_current_school; ?></td>
                <th>Current Class:</th>
                <td><?php echo $member_current_class; ?></td>
            </tr>
            <tr>
                <th>Sports Activities:</th>
                <td><?php echo $member_sports; ?></td>
                <th>Permanent Address:</th>
                <td><?php echo $member_permanent_address; ?></td>
            </tr>
            <tr>
                <th>Passport Photo:</th>
                <td><?php echo "<a href='../../images/passport-photos/members/$member_passport_photo' target='_blank'>View Document <i class='fa fa-external-link'></i></a>"; ?></td>
                <th>ID Proof:</th>
                <td><?php echo "<a href='../../images/id-proofs/members/$member_id_proof' target='_blank'>View Document <i class='fa fa-external-link'></i></a>"; ?></td>
            </tr>
        </tbody>
        <thead>
            <tr>
                <th colspan="4">Guardian Details</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Fullname:</th>
                <td><?php echo $guardian_fullname; ?></td>
                <th>Email:</th>
                <td><?php echo "<a href='mailto:$guardian_email'>$guardian_email</a>"; ?></td>
            </tr>
            <tr>
                <th>Phone:</th>
                <td><?php echo "<a href='tel:$guardian_phone'>$guardian_phone</a>"; ?></td>
                <th>Relation with Member:</th>
                <td><?php echo $guardian_relation; ?></td>
            </tr>
            <tr>
                <th>Occupation:</th>
                <td><?php echo $guardian_occupation; ?></td>
                <th>Permanent Address:</th>
                <td><?php echo $guardian_permanent_address; ?></td>
            </tr>
            <tr>
                <th>Passport Photo:</th>
                <td><?php echo "<a href='../../images/passport-photos/guardians/$guardian_passport_photo' target='_blank'>View Document <i class='fa fa-external-link'></i></a>"; ?></td>
                <th>ID Proof:</th>
                <td><?php echo "<a href='../../images/id-proofs/guardians/$guardian_id_proof' target='_blank'>View Document <i class='fa fa-external-link'></i></a>"; ?></td>
            </tr>
        </tbody>
        <thead>
            <tr>
                <th colspan="4">Emergency Contact Details</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th colspan="4">Emergency 1 Details</th>
            </tr>
            <tr>
                <th>Fullname:</th>
                <td><?php echo $emergency_1_fullname; ?></td>
                <th>Phone:</th>
                <td><?php echo "<a href='tel:$emergency_1_phone'>$emergency_1_phone</a>"; ?></td>
            </tr>
            <tr>
                <th>Relation:</th>
                <td><?php echo $emergency_1_relation; ?></td>
                <th>ID Proof:</th>
                <td><?php echo "<a href='../../images/id-proofs/emergency1/$emergency_1_id_proof' target='_blank'>View Document <i class='fa fa-external-link'></i></a>"; ?></td>
            </tr>
            <tr>
                <th colspan="4">Emergency 2 Details</th>
            </tr>
            <tr>
                <th>Fullname:</th>
                <td><?php echo $emergency_2_fullname; ?></td>
                <th>Phone:</th>
                <td><?php echo "<a href='tel:$emergency_2_phone'>$emergency_2_phone</a>"; ?></td>
            </tr>
            <tr>
                <th>Relation:</th>
                <td><?php echo $emergency_2_relation; ?></td>
                <th>ID Proof:</th>
                <td><?php echo "<a href='../../images/id-proofs/emergency2/$emergency_2_id_proof' target='_blank'>View Document <i class='fa fa-external-link'></i></a>"; ?></td>
            </tr>
        </tbody>
        <thead>
            <tr>
                <th colspan="4">Medical Details</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Initial Weight:</th>
                <td><?php echo $initial_weight . "KG"; ?></td>
                <th>Initial Height:</th>
                <td><?php echo $initial_height . "CM"; ?></td>
            </tr>
            <tr>
                <th>Current Weight:</th>
                <td><?php echo $current_weight . "KG"; ?></td>
                <th>Current Height:</th>
                <td><?php echo $current_height . "CM"; ?></td>
            </tr>
            <tr>
                <th>Initial BMI:</th>
                <td><?php echo $initial_bmi . "KG/m<sup>2</sup>"; ?></td>
                <th>Current BMI:</th>
                <td><?php echo $current_bmi . "KG/m<sup>2</sup>"; ?></td>
            </tr>
            <tr>
                <th>Allergies (if any):</th>
                <td><?php echo $allergies; ?></td>
                <th>Existing Health Issues:</th>
                <td><?php echo $existing_health_issues; ?></td>
            </tr>
            <tr>
                <th>Physical Limitations:</th>
                <td><?php echo $physical_limitations; ?></td>
                <th>Current Medications:</th>
                <td><?php echo $medications; ?></td>
            </tr>
        </tbody>
        <thead>
            <tr>
                <th colspan="4">Membership Details</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>Program:</th>
                <td><?php echo $program_name; ?></td>
                <th>Membership Status:</th>
                <td><?php echo $membership_status_display; ?></td>
            </tr>
            <tr>
                <th>Membership Start Date:</th>
                <td><?php echo $membership_start_date; ?></td>
                <th>Membership End Date:</th>
                <td><?php echo $membership_end_date; ?></td>
            </tr>
            <tr>
                <th>Member Added On:</th>
                <td><?php echo $member_added_on; ?></td>
            </tr>
        </tbody>
    </table>
</div>