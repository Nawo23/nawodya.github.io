<?php
  $page_title = 'Add Supplier';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
  page_require_level(2);
?>
<?php
 if(isset($_POST['add_supplier'])){
   // Required fields for adding supplier
   $req_fields = array('supplier-name', 'contact-person', 'phone-number', 'email', 'city');
   validate_fields($req_fields);

   if(empty($errors)){
     $s_name        = remove_junk($db->escape($_POST['supplier-name']));
     $s_contact     = remove_junk($db->escape($_POST['contact-person']));
     $s_phone       = remove_junk($db->escape($_POST['phone-number']));
     $s_email       = remove_junk($db->escape($_POST['email']));
     $s_city        = remove_junk($db->escape($_POST['city']));
     $date          = make_date();

     // Insert into suppliers table (supplier_id is auto-generated, so we don't include it here)
     $query  = "INSERT INTO suppliers (";
     $query .= " supplier_name, contact_person, phone_number, email, city, date";
     $query .= ") VALUES (";
     $query .= " '{$s_name}', '{$s_contact}', '{$s_phone}', '{$s_email}', '{$s_city}', '{$date}'";
     $query .= ") ON DUPLICATE KEY UPDATE supplier_name='{$s_name}'";

     if($db->query($query)){
       $session->msg('s', "Supplier added successfully.");
       redirect('add_supplier.php', false);
     } else {
       $session->msg('d', 'Failed to add supplier.');
       redirect('add_supplier.php', false);
     }

   } else {
     $session->msg("d", $errors);
     redirect('add_supplier.php', false);
   }
 }

?>
<?php include_once('layouts/header.php'); ?>
<div class="row">
  <div class="col-md-12">
    <?php echo display_msg($msg); ?>
  </div>
</div>
  <div class="row">
  <div class="col-md-8">
      <div class="panel panel-default">
        <div class="panel-heading">
          <strong>
            <span class="glyphicon glyphicon-th"></span>
            <span>Add New Supplier</span>
         </strong>
        </div>
        <div class="panel-body">
         <div class="col-md-12">
          <form method="post" action="add_supplier.php" class="clearfix">
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-th-large"></i>
                  </span>
                  <input type="text" class="form-control" name="supplier-name" placeholder="Supplier Name">
               </div>
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-user"></i>
                  </span>
                  <input type="text" class="form-control" name="contact-person" placeholder="Contact Person">
               </div>
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-earphone"></i>
                  </span>
                  <input type="text" class="form-control" name="phone-number" placeholder="Phone Number">
               </div>
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-envelope"></i>
                  </span>
                  <input type="text" class="form-control" name="email" placeholder="Email Address">
               </div>
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-map-marker"></i>
                  </span>
                  <input type="text" class="form-control" name="city" placeholder="City">
               </div>
              </div>
              <button type="submit" name="add_supplier" class="btn btn-danger">Add Supplier</button>
          </form>
         </div>
        </div>
      </div>
    </div>
  </div>

<?php include_once('layouts/footer.php'); ?>
