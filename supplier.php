<?php
  $page_title = 'All Suppliers';
  require_once('includes/load.php');
  // Check what level user has permission to view this page
  page_require_level(2);
  $suppliers = join_supplier_table(); // Function to join supplier data
?>
<?php include_once('layouts/header.php'); ?>
  <div class="row">
     <div class="col-md-12">
       <?php echo display_msg($msg); ?>
     </div>
    <div class="col-md-12">
      <div class="panel panel-default">
        <div class="panel-heading clearfix">
         <div class="pull-right">
           <a href="add_supplier.php" class="btn btn-primary">Add New</a>
         </div>
        </div>
        <div class="panel-body">
          <table class="table table-bordered">
            <thead>
              <tr>
                <th class="text-center" style="width: 50px;">#</th>
                <th> Supplier Name </th>
                <th> Contact Person </th>
                <th class="text-center" style="width: 15%;"> Phone </th>
                <th class="text-center" style="width: 15%;"> Date Added </th>
                <th class="text-center" style="width: 100px;"> Actions </th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($suppliers as $supplier):?>
              <tr>
                <td class="text-center"><?php echo count_id();?></td>
                <td> <?php echo remove_junk($supplier['supplier_name']); ?></td>
                <td> <?php echo remove_junk($supplier['contact_person']); ?></td>
                <td> <?php echo remove_junk($supplier['phone_number']); ?></td>
                <td> <?php echo read_date($supplier['date']); ?></td>
                <td class="text-center">
                  <div class="btn-group">
                    <a href="edit_supplier.php?id=<?php echo isset($supplier['id']) ? (int)$supplier['id'] : 0; ?>" class="btn btn-info btn-xs" title="Edit" data-toggle="tooltip">
                      <span class="glyphicon glyphicon-edit"></span>
                    </a>
                    <a href="delete_supplier.php?id=<?php echo isset($supplier['id']) ? (int)$supplier['id'] : 0; ?>" class="btn btn-danger btn-xs" title="Delete" data-toggle="tooltip">
                      <span class="glyphicon glyphicon-trash"></span>
                    </a>
                  </div>
                </td>
              </tr>
             <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
<?php include_once('layouts/footer.php'); ?>
