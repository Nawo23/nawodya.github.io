<?php
  $page_title = 'Add Sale';
  require_once('includes/load.php');
  // Check what level user has permission to view this page
  page_require_level(2);
?>

<?php
 if(isset($_POST['add_sale'])){
   // Required fields for adding a sale
   $req_fields = array('product-name', 'quantity', 'total', 'date');
   validate_fields($req_fields);

   if(empty($errors)){
     $product_name = remove_junk($db->escape($_POST['product-name']));
     $quantity     = remove_junk($db->escape($_POST['quantity']));
     $total        = remove_junk($db->escape($_POST['total']));
     $sale_date    = remove_junk($db->escape($_POST['date']));

     // Insert into sales table
     $query  = "INSERT INTO sales (";
     $query .= " product_name, quantity, total, date";
     $query .= ") VALUES (";
     $query .= " '{$product_name}', '{$quantity}', '{$total}', '{$sale_date}'";
     $query .= ")";

     if($db->query($query)){
       $session->msg('s', "Sale added successfully.");
       redirect('add_sale.php', false);
     } else {
       $session->msg('d', 'Failed to add sale.');
       redirect('add_sale.php', false);
     }

   } else {
     $session->msg("d", $errors);
     redirect('add_sale.php', false);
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
            <span>Add New Sale</span>
         </strong>
        </div>
        <div class="panel-body">
         <div class="col-md-12">
          <form method="post" action="add_sale.php" class="clearfix">
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-barcode"></i>
                  </span>
                  <input type="text" class="form-control" name="product-name" placeholder="Product Name">
               </div>
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-list-alt"></i>
                  </span>
                  <input type="number" class="form-control" name="quantity" placeholder="Quantity">
               </div>
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-usd"></i>
                  </span>
                  <input type="text" class="form-control" name="total" placeholder="Total">
               </div>
              </div>
              <div class="form-group">
                <div class="input-group">
                  <span class="input-group-addon">
                   <i class="glyphicon glyphicon-calendar"></i>
                  </span>
                  <input type="date" class="form-control" name="date" placeholder="Date">
               </div>
              </div>
              <button type="submit" name="add_sale" class="btn btn-primary">Add Sale</button>
          </form>
         </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include_once('layouts/footer.php'); ?>
