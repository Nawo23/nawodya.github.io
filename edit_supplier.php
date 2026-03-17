<?php
  $page_title = 'Edit Supplier';
  require_once('includes/load.php');
  // Checkin What level user has permission to view this page
   page_require_level(2);
?>
<?php
$supplier = find_by_id('suppliers', (int)$_GET['id']);
if(!$supplier){
  $session->msg("d", "Missing supplier id.");
  redirect('supplier.php');
}
?>
<?php
 if(isset($_POST['supplier'])){
    $req_fields = array('supplier-name', 'contact-person', 'phone-number', 'email', 'city');
    validate_fields($req_fields);

   if(empty($errors)){
       $s_name         = remove_junk($db->escape($_POST['supplier-name']));
       $s_contact      = remove_junk($db->escape($_POST['contact-person']));
       $s_phone        = remove_junk($db->escape($_POST['phone-number']));
       $s_email        = remove_junk($db->escape($_POST['email']));
       $s_city         = remove_junk($db->escape($_POST['city']));
       $date           = make_date();
       
       $query   = "UPDATE suppliers SET";
       $query  .= " supplier_name='{$s_name}', contact_person='{$s_contact}',";
       $query  .= " phone_number='{$s_phone}', email='{$s_email}', city='{$s_city}', date_added='{$date}'";
       $query  .= " WHERE supplier_id ='{$supplier['supplier_id']}'";
       
       $result = $db->query($query);
       if($result && $db->affected_rows() === 1){
         $session->msg('s', "Supplier updated ");
         redirect('supplier.php', false);
       } else {
         $session->msg('d', 'Sorry, failed to update!');
         redirect('edit_supplier.php?id=' . $supplier['supplier_id'], false);
       }

   } else {
       $session->msg("d", $errors);
       redirect('edit_supplier.php?id= 1' . $supplier['supplier_id'], false);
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
    <div class="panel panel-default">
      <div class="panel-heading">
        <strong>
          <span class="glyphicon glyphicon-th"></span>
          <span>Edit Supplier</span>
       </strong>
      </div>
      <div class="panel-body">
       <div class="col-md-7">
         <form method="post" action="edit_supplier.php?id=<?php echo (int)$supplier['id'] ?>">
            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon">
                 <i class="glyphicon glyphicon-th-large"></i>
                </span>
                <input type="text" class="form-control" name="supplier-name" value="<?php echo remove_junk($supplier['supplier_name']); ?>">
             </div>
            </div>

            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon">
                 <i class="glyphicon glyphicon-user"></i>
                </span>
                <input type="text" class="form-control" name="contact-person" value="<?php echo remove_junk($supplier['contact_person']); ?>">
             </div>
            </div>

            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon">
                 <i class="glyphicon glyphicon-earphone"></i>
                </span>
                <input type="text" class="form-control" name="phone-number" value="<?php echo remove_junk($supplier['phone_number']); ?>">
             </div>
            </div>

            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon">
                 <i class="glyphicon glyphicon-envelope"></i>
                </span>
                <input type="text" class="form-control" name="email" value="<?php echo remove_junk($supplier['email']); ?>">
             </div>
            </div>

            <div class="form-group">
              <div class="input-group">
                <span class="input-group-addon">
                 <i class="glyphicon glyphicon-map-marker"></i>
                </span>
                <input type="text" class="form-control" name="city" value="<?php echo remove_junk($supplier['city']); ?>">
             </div>
            </div>

            <button type="submit" name="supplier" class="btn btn-danger">Update</button>
        </form>
       </div>
      </div>
    </div>
</div>

<?php include_once('layouts/footer.php'); ?>
