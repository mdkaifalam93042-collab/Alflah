<?php
if ( !isset( $_SESSION ) ) {
    session_start();
}
error_reporting( E_ALL );
ini_set( 'display_errors', 1 );
ini_set( 'display_startup_errors', 1 );

require '../config/config.php';
require 'functions/registration.php';
require 'functions/authentication.php';

$db = new dbClass();
$auth = new AdminManager();
$auth->checkSession(); $regAdmin = new Registration(); $allRegs =
$regAdmin->getAllRegistrations(); if ( !$allRegs ) { $allRegs = []; } 

// DELETE FUNCTIONALITY

if(isset($_GET['delete'])){

    $id = $_GET['delete'];

    // FETCH OLD DATA

    $query = "SELECT * FROM pdf_items WHERE id = :id";

    $params = [

        ':id' => $id

    ];

    $data = $db->getData($query, $params);

    if($data){

        // DELETE IMAGE

        $imagePath = "uploads/images/".$data['image'];

        if(file_exists($imagePath)){

            unlink($imagePath);

        }

        // DELETE PDF

        $pdfPath = "uploads/pdfs/".$data['pdf_file'];

        if(file_exists($pdfPath)){

            unlink($pdfPath);

        }

        // DELETE DATABASE

        $deleteQuery = "DELETE FROM pdf_items WHERE id = :id";

        $deleteParams = [

            ':id' => $id

        ];

        $deleted = $db->executeStatement(
            $deleteQuery,
            $deleteParams
        );

        if ($deleted) {
            $_SESSION['msg'] = 'PDF deleted successfully.';
        } else {
            $_SESSION['errmsg'] = 'Failed to delete the PDF.';
        }

    } else {
        $_SESSION['errmsg'] = 'PDF item not found.';
    }

    header("Location: registration_inquiries.php");
    exit;

}

// STATUS TOGGLE FUNCTIONALITY

if(isset($_GET['toggle'])){

    $id = $_GET['toggle'];

    // FETCH CURRENT STATUS

    $statusQuery = "SELECT * FROM pdf_items
                    WHERE id = :id";

    $statusParams = [

        ':id' => $id

    ];

    $item = $db->getData(
        $statusQuery,
        $statusParams
    );

    if($item){

        // TOGGLE STATUS

        $newStatus =
        ($item['status'] == 1) ? 0 : 1;

        // UPDATE STATUS

        $updateQuery = "UPDATE pdf_items
                        SET status = :status
                        WHERE id = :id";

        $updateParams = [

            ':status' => $newStatus,
            ':id' => $id

        ];

        $updated = $db->updateData(
            $updateQuery,
            $updateParams
        );

        if($updated){

            $_SESSION['msg'] =
            'Status updated successfully.';

        }else{

            $_SESSION['errmsg'] =
            'Failed to update status.';

        }

    }

    header("Location: registration_inquiries.php");
    exit;

}


?>

<!doctype html>
<html lang="en" dir="ltr" data-startbar="light" data-bs-theme="light">
  <head>
    <meta charset="utf-8" />
    <title>
      <?php echo isset($websiteTitle) ? $websiteTitle : 'Admin'; ?> |
    PDF Management
    </title>
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1, shrink-to-fit=no"
    />
       <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/css/icofont.min.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/iconoir-icons/iconoir@main/css/iconoir.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css">
    <link rel="shortcut icon" href="images/favicon.png" />
    <link
      href="libs/simple-datatables/style.css"
      rel="stylesheet"
      type="text/css"
    />
    <link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <link href="css/icons.min.css" rel="stylesheet" type="text/css" />
    <link
      href="libs/toastr/css/toastr.min.css"
      rel="stylesheet"
      type="text/css"
    />
    <link href="css/app.min.css" rel="stylesheet" type="text/css" />
  </head>

  <body>
    <?php include 'include/header.php'; ?> <?php include 'include/sidebar.php';
    ?>

    <div class="page-wrapper">
      <div class="page-content">
        <div class="container-fluid">
          <div class="row">
            <div class="col-12">
              <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">

    <h2 class="card-title mb-0">
        PDF Management
    </h2>

    <a href="add-pdf.php"
       class="btn btn-primary">

        <i class="fas fa-plus"></i>

        Add PDF

    </a>

</div>
               
                <div class="card-body">
                  <div class="table-responsive">
                    <table class="table align-middle" id="regs_datatable">
                      <thead class="table-light">
                        <tr>
                          <th class="ps-3">S.No</th>
                          <th>Category</th>
                         
                          <th>Image</th>
                          <th>Pdf_File</th>
                          <th>Created At</th>
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php $query = 'SELECT * FROM pdf_items ORDER BY id
                        DESC'; $pdfData = $db->getAllData( $query ); $i = 1; if
                        ( $pdfData ) { foreach ( $pdfData as $row ) { ?>

                        <tr>
                          <!-- S.NO -->

                          <td class="ps-3"><?php echo $i++; ?></td>

                          <!-- TITLE -->

                         <td><?php echo $row['category']; ?></td>

                          <!-- SLUG -->


                          <!-- IMAGE -->

                          <td>
                            <img
                              src="uploads/images/<?php echo $row['image']; ?>"
                              width="70"
                              height="70"
                              style="object-fit: cover; border-radius: 10px"
                            />
                          </td>

                          <!-- PDF -->

                          <td>
                            <a
                              href="uploads/pdfs/<?php echo $row['pdf_file']; ?>"
                              target="_blank"
                              class="btn btn-primary btn-sm"
                            >
                              View PDF
                            </a>
                          </td>

                          <!-- CREATED DATE -->

                          <td>
                            <?php echo date( 'd M Y', strtotime( $row[
                            'created_at' ] ) ); ?>
                          </td>

                          <!-- ACTION -->

                          <td>
                            <!-- EDIT -->

                            <a
                              href="edit-pdf.php?id=<?php echo $row['id']; ?>"
                              class="btn btn-success btn-sm"
                            >
                              <i class="fas fa-edit"></i>
                            </a>

                            <!-- DELETE -->

                            <a
  href="?delete=<?php echo $row['id']; ?>"
  class="btn btn-danger btn-sm"
  onclick="return confirm('Delete this item?');"
>
    <i class="fas fa-trash"></i>
</a>
                            </a>
                            <!-- STATUS BUTTON -->

<a href="?toggle=<?php echo $row['id']; ?>"
   class="btn btn-sm
   <?php echo ($row['status'] == 1)
   ? 'btn-success'
   : 'btn-secondary'; ?>">

    <?php if($row['status'] == 1){ ?>

        <i class="fas fa-eye"></i>

    <?php }else{ ?>

        <i class="fas fa-eye-slash"></i>

    <?php } ?>

</a>
                          </td>
                        </tr>

                        <?php } } else { ?>

                        <tr>
                          <td colspan="6" class="text-center text-danger">
                            No Data Found
                          </td>
                        </tr>

                        <?php } ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <?php include 'include/footer.php'; ?>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="confirmDeleteModal" tabindex="-1">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title">Confirm Deletion</h5>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
            ></button>
          </div>
          <div class="modal-body">
            Are you sure you want to delete the selected documents? This action
            cannot be undone.
          </div>
          <div class="modal-footer">
            <button
              type="button"
              class="btn btn-secondary"
              data-bs-dismiss="modal"
            >
              Cancel
            </button>
            <button type="button" id="confirmDeleteBtn" class="btn btn-danger">
              Delete
            </button>
          </div>
        </div>
      </div>
    </div>

    <script src="js/jquery-3.6.0.js"></script>
    <script src="libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="libs/simple-datatables/umd/simple-datatables.js"></script>
    <script src="libs/toastr/js/toastr.min.js"></script>
    <script src="js/app.js"></script>
    <script>
      <?php if (isset($_SESSION['msg'])): ?>
        toastr.success(<?php echo json_encode($_SESSION['msg']); ?>);
        <?php unset($_SESSION['msg']); ?>
      <?php endif; ?>

      <?php if (isset($_SESSION['errmsg'])): ?>
        toastr.error(<?php echo json_encode($_SESSION['errmsg']); ?>);
        <?php unset($_SESSION['errmsg']); ?>
      <?php endif; ?>

      $(document).ready(function () {});
    </script>
  </body>
</html>
