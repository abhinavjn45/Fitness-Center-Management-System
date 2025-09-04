<h5 class="card-title">Edit Member Details</h5>
<p class="card-text">Only Edit the fields you want to change, and do not leave any field empty if already filled unless you want to make it empty!</p>

<?php echo $err_msg; ?>

<div class="table-responsive">
    <table class="table table-hover">
        <form action="" method="post">
            <thead>
                <tr>
                    <th colspan="4">Member Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>Fullname:</th>
                    <td>
                        <input type="text" name="edit_member_fullname" id="edit_member_fullname" class="form-control form-control-sm" value="<?php echo $member_fullname; ?>" required>
                    </td>
                    <th>Gender:</th>
                    <td>
                        <select name="edit_member_gender" id="edit_member_gender" class="form-control form-control-sm" required>
                            <option value="Male" <?php if ($member_gender == 'Male') { echo "selected"; } ?>>Male</option>
                            <option value="Female" <?php if ($member_gender == 'Female') { echo "selected"; } ?>>Female</option>
                            <option value="Other" <?php if ($member_gender == 'Other') { echo "selected"; } ?>>Other</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th>Date of Birth:</th>
                    <td>
                        <input type="date" name="edit_member_dob" id="edit_member_dob" class="form-control form-control-sm" value="<?php echo $row_member_details['member_date_of_birth']; ?>" required>
                    </td>
                    <th>Current School:</th>
                    <td>
                        <input type="text" name="edit_member_current_school" id="edit_member_current_school" class="form-control form-control-sm" value="<?php echo $member_current_school; ?>" required>
                    </td>
                </tr>
                <tr>
                    <th>Current Class:</th>
                    <td>
                        <select name="edit_member_current_class" id="edit_member_current_class" class="form-control form-control-sm" required>
                            <option value="Nursery" <?php if ($member_current_class == 'Nursery') { echo "selected"; } ?>>Nursery</option>
                            <option value="LKG" <?php if ($member_current_class == 'LKG') { echo "selected"; } ?>>LKG</option>
                            <option value="HKG" <?php if ($member_current_class == 'HKG') { echo "selected"; } ?>>HKG</option>
                            <option value="1st" <?php if ($member_current_class == '1st') { echo "selected"; } ?>>1st</option>
                            <option value="2nd" <?php if ($member_current_class == '2nd') { echo "selected"; } ?>>2nd</option>
                            <option value="3rd" <?php if ($member_current_class == '3rd') { echo "selected"; } ?>>3rd</option>
                            <option value="4th" <?php if ($member_current_class == '4th') { echo "selected"; } ?>>4th</option>
                            <option value="5th" <?php if ($member_current_class == '5th') { echo "selected"; } ?>>5th</option>
                            <option value="6th" <?php if ($member_current_class == '6th') { echo "selected"; } ?>>6th</option>
                            <option value="7th" <?php if ($member_current_class == '7th') { echo "selected"; } ?>>7th</option>
                            <option value="8th" <?php if ($member_current_class == '8th') { echo "selected"; } ?>>8th</option>
                            <option value="9th" <?php if ($member_current_class == '9th') { echo "selected"; } ?>>9th</option>
                            <option value="10th" <?php if ($member_current_class == '10th') { echo "selected"; } ?>>10th</option>
                            <option value="11th" <?php if ($member_current_class == '11th') { echo "selected"; } ?>>11th</option>
                            <option value="12th" <?php if ($member_current_class == '12th') { echo "selected"; } ?>>12th</option>
                        </select>    
                    </td>
                    <th>Sports Activities:</th>
                    <td>
                        <input type="text" name="edit_member_current_sports" id="edit_member_current_sports" class="form-control form-control-sm" value="<?php echo $member_sports; ?>">
                    </td>
                </tr>
                <tr>
                    <th>Permanent Address:</th>
                    <td colspan="3">
                        <input type="text" name="edit_member_permanent_address" id="edit_member_permanent_address" class="form-control form-control-sm" value="<?php echo $member_permanent_address; ?>" required>
                    </td>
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
                    <td>
                        <input type="text" name="edit_guardian_fullname" id="edit_guardian_fullname" class="form-control form-control-sm" value="<?php echo $guardian_fullname; ?>" required>
                    </td>
                    <th>Phone:</th>
                    <td>
                        <input type="tel" pattern="[0-9]{10}" name="edit_guardian_phone" id="edit_guardian_phone" class="form-control form-control-sm" value="<?php echo $guardian_phone; ?>" required>
                    </td>
                </tr>
                <tr>
                    <th>Relation with Member:</th>
                    <td>
                        <select name="edit_relation_with_member" id="edit_relation_with_member" class="form-control" required>
                            <option value="Father" <?php if ($guardian_relation == 'Father') { echo "selected"; } ?>>Father</option>
                            <option value="Mother" <?php if ($guardian_relation == 'Mother') { echo "selected"; } ?>>Mother</option>
                            <option value="Legal Guardian" <?php if ($guardian_relation == 'Legal Guardian') { echo "selected"; } ?>>Legal Guardian</option>
                            <option value="Guardian" <?php if ($guardian_relation == 'Guardian') { echo "selected"; } ?>>Guardian</option>
                        </select>
                    </td>
                    <th>Occupation:</th>
                    <td>
                        <input type="text" name="edit_guardian_occupation" id="edit_guardian_occupation" class="form-control form-control-sm" value="<?php echo $guardian_occupation; ?>" required>
                    </td>
                </tr>
                <tr>
                    <th>Permanent Address:</th>
                    <td colspan="3">
                        <input type="text" name="edit_guardian_permanent_address" id="edit_guardian_permanent_address" class="form-control form-control-sm" value="<?php echo $guardian_permanent_address; ?>" required>
                    </td>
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
                    <td>
                        <input type="text" name="edit_emergency_1_fullname" id="edit_emergency_1_fullname" class="form-control form-control-sm" value="<?php echo $emergency_1_fullname;?>" required>
                    </td>
                    <th>Phone:</th>
                    <td>
                        <input type="tel" name="edit_emergency_1_phone" id="edit_emergency_1_phone" class="form-control form-control-sm" value="<?php echo $emergency_1_phone; ?>" required>
                    </td>
                </tr>
                <tr>
                    <th>Relation:</th>
                    <td>
                        <select name="edit_emergency_1_relation_with_member" id="edit_emergency_1_relation_with_member" class="form-control" required>
                            <option value="Father" <?php if ($emergency_1_relation == 'Father') { echo "selected"; } ?>>Father</option>
                            <option value="Mother" <?php if ($emergency_1_relation == 'Mother') { echo "selected"; } ?>>Mother</option>
                            <option value="Legal Guardian" <?php if ($emergency_1_relation == 'Legal Guardian') { echo "selected"; } ?>>Legal Guardian</option>
                            <option value="Guardian" <?php if ($emergency_1_relation == 'Guardian') { echo "selected"; } ?>>Guardian</option>
                        </select>
                    </td>
                </tr>
                <tr>
                    <th colspan="4">Emergency 2 Details</th>
                </tr>
                <tr>
                    <th>Fullname:</th>
                    <td>
                        <input type="text" name="edit_emergency_2_fullname" id="edit_emergency_2_fullname" class="form-control form-control-sm" value="<?php echo $emergency_2_fullname;?>" required>
                    </td>
                    <th>Phone:</th>
                    <td>
                        <input type="tel" name="edit_emergency_2_phone" id="edit_emergency_2_phone" class="form-control form-control-sm" value="<?php echo $emergency_2_phone; ?>" required>
                    </td>
                </tr>
                <tr>
                    <th>Relation:</th>
                    <td>
                        <select name="edit_emergency_2_relation_with_member" id="edit_emergency_2_relation_with_member" class="form-control" required>
                            <option value="Father" <?php if ($emergency_2_relation == 'Father') { echo "selected"; } ?>>Father</option>
                            <option value="Mother" <?php if ($emergency_2_relation == 'Mother') { echo "selected"; } ?>>Mother</option>
                            <option value="Legal Guardian" <?php if ($emergency_2_relation == 'Legal Guardian') { echo "selected"; } ?>>Legal Guardian</option>
                            <option value="Guardian" <?php if ($emergency_2_relation == 'Guardian') { echo "selected"; } ?>>Guardian</option>
                        </select>
                    </td>
                </tr>
            </tbody>
            <thead>
                <tr>
                    <th colspan="4">Medical Details</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>Allergies (if any):</th>
                    <td>
                        <input type="text" class="form-control" value="<?php echo $allergies; ?>" name="edit_member_allergies" id="edit_member_allergies">
                    </td>
                    <th>Existing Health Issues:</th>
                    <td>
                        <input type="text" class="form-control" value="<?php echo $existing_health_issues; ?>" name="edit_existing_health_issues" id="edit_existing_health_issues">
                    </td>
                </tr>
                <tr>
                    <th>Physical Limitations:</th>
                    <td>
                        <input type="text" class="form-control" value="<?php echo $physical_limitations; ?>" name="edit_physical_limitations" id="edit_physical_limitations">    
                    </td>
                    <th>Current Medications:</th>
                    <td>
                        <input type="text" class="form-control" value="<?php echo $medications; ?>" name="edit_medications" id="edit_medications">
                    </td>
                </tr>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4">
                        <input type="submit" value="Save Changes" name="edit_details" id="edit_details" class="btn btn-primary btn-block">
                    </td>
                </tr>
            </tfoot>
        </form>
    </table>
</div>