            <?php
            $student = $this->session->userdata('student');
            $id = $student['id'];
            $this->db->select('*');
            $this->db->from('online_admissions');
            $this->db->where('id', $id);
            $query = $this->db->get();
            $applicants = $query->row();
            ?>
<div class="container">
    
    <?php
if ($this->session->flashdata('msg')) {
    $message = $this->session->flashdata('msg');
    echo $message;
    $this->session->unset_userdata('msg');
}
?>
    <form method="post">
    <h4 style="color: #0768ff;">My Profile</h4>
<div class="form-group mb-3">
                <label><?php echo $this->lang->line('first_name'); ?></label><small class="req"> *</small>
                <input id="firstname" name="firstname" placeholder="" type="text" class="form-control"  value="<?php echo $applicants->firstname; ?>" autocomplete="off" />
                <span class="text-danger"><?php echo form_error('firstname'); ?></span>
</div>

<div class="form-group mb-3">
                <label><?php echo $this->lang->line('last_name'); ?></label>
                <input id="lastname" name="lastname" placeholder="" type="text" class="form-control"  value="<?php echo$applicants->lastname; ?>" autocomplete="off" />
                <span class="text-danger"><?php echo form_error('lastname'); ?></span>
</div>

<div class="form-group mb-3">
    <label><?php echo $this->lang->line('gender'); ?></label><small class="req"> *</small>
    <select class="form-control" name="gender">
        <option value=""><?php echo $this->lang->line('select'); ?></option>
        <?php foreach ($genderList as $key => $value) { ?>
            <option value="<?php echo $key; ?>" <?php echo set_select('gender', $key, ($student['gender'] == $key)); ?>>
                <?php echo $value; ?>
            </option>
        <?php } ?>
    </select>
    <span class="text-danger"><?php echo form_error('gender'); ?></span>
</div>

            
            
  <div class="form-group mb-3">
                <label><?php echo $this->lang->line('date_of_birth'); ?></label><small class="req"> *</small>
                <input  type="date" class="form-control date2"  value="<?php echo $applicants->dob; ?>" id="dob" name="dob" />
                <span class="text-danger"><?php echo form_error('dob'); ?></span>
            </div>
  
 <div class="form-group mb-3">
                <label><?php echo $this->lang->line('mobile_number'); ?></label>
                <input  type="text" class="form-control"  value="<?php echo $applicants->mobileno; ?>" id="mobileno" name="mobileno" readonly autocomplete="off"/>
                <span class="text-danger"><?php echo form_error('mobileno'); ?></span>
            </div>
            
            
 <div class="form-group mb-3">
                <label><?php echo $this->lang->line('email'); ?></label><small class="req"> *</small>
                <input  type="text" class="form-control"  value="<?php echo $applicants->email; ?>" id="email" name="email" readonly autocomplete="off"/>
                <span class="text-danger"><?php echo form_error('email'); ?></span>
</div>


  <button type="submit" class="btn btn-primary">Update Profile</button>
</form>
</div>