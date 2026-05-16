<?php

if (!isset($_SESSION)) {
    session_start();
}

require '../config/config.php';

require 'functions/authentication.php';

$db = new dbClass();

$auth = new AdminManager();

$auth->checkSession();

$id = $_GET['id'];

$query = 'SELECT * FROM pdf_items WHERE id = :id';

$params = [
    ':id' => $id
];

$data = $db->getData( $query, $params );

if ( !$data ) {
    die( 'Data Not Found' );
}

if ( isset( $_POST[ 'update' ] ) ) {

    $category = $_POST[ 'category' ];

    $slug = $db->slug($category);

    // OLD FILES

    $oldImage = $data[ 'image' ];
    $oldPdf   = $data[ 'pdf_file' ];

    // IMAGE UPDATE

    if ( !empty( $_FILES[ 'image' ][ 'name' ] ) ) {

        // DELETE OLD IMAGE

        if ( file_exists( 'uploads/images/'.$oldImage ) ) {
            unlink( 'uploads/images/'.$oldImage );
        }

        $newImage = time().'_'.$_FILES[ 'image' ][ 'name' ];

        move_uploaded_file(
            $_FILES[ 'image' ][ 'tmp_name' ],
            'uploads/images/'.$newImage
        );

    } else {

        $newImage = $oldImage;

    }

    // PDF UPDATE

    if ( !empty( $_FILES[ 'pdf' ][ 'name' ] ) ) {

        // DELETE OLD PDF

        if ( file_exists( 'uploads/pdfs/'.$oldPdf ) ) {
            unlink( 'uploads/pdfs/'.$oldPdf );
        }

        $newPdf = time().'_'.$_FILES[ 'pdf' ][ 'name' ];

        move_uploaded_file(
            $_FILES[ 'pdf' ][ 'tmp_name' ],
            'uploads/pdfs/'.$newPdf
        );

    } else {

        $newPdf = $oldPdf;

    }

    // UPDATE QUERY






$updateQuery = "UPDATE pdf_items
                SET
                slug = :slug,
                category = :category,
                image = :image,
                pdf_file = :pdf
                WHERE id = :id";
$updateParams = [

    ':slug' => $slug,
    ':category' => $category,
    ':image' => $newImage,
    ':pdf'   => $newPdf,
    ':id'    => $id

];
    $update = $db->updateData(
        $updateQuery,
        $updateParams
    );

    if ( $update ) {

        $_SESSION['msg'] = 'PDF updated successfully.';
       
         header("Location: registration_inquiries.php");
        exit;

    } else {

        $_SESSION['errmsg'] = 'Update Failed.';
       header("Location: registration_inquiries.php");
        exit;

    }

}
?>

<!DOCTYPE html>
<html lang = 'en'>

<head>

<meta charset = 'utf-8'>

<title>Edit PDF</title>

<meta name = 'viewport'
content = 'width=device-width, initial-scale=1'>

<link href = 'css/bootstrap.min.css'
rel = 'stylesheet'>

<link href = 'css/app.min.css'
rel = 'stylesheet'>

<link href = 'libs/toastr/css/toastr.min.css'
rel = 'stylesheet'>
 <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css" />
         <link href="css/icons.min.css" rel="stylesheet" type="text/css" />
         <link href="libs/toastr/css/toastr.min.css" rel="stylesheet" type="text/css" />
         <link href="css/app.min.css" rel="stylesheet" type="text/css" />
         <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/css/icofont.min.css">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/iconoir-icons/iconoir@main/css/iconoir.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/line-awesome/1.3.0/line-awesome/css/line-awesome.min.css">
</head>

<body>
<?php include 'include/header.php'; ?>

<?php include 'include/sidebar.php'; ?>
<div class="page-wrapper">

    <div class="page-content">

        <div class="container-fluid">

            <div class="row">

                <div class="col-lg-8 mx-auto">

<div class = 'card   border-0'>

<div class = 'card-header d-flex justify-content-between align-items-center'>

<h4 class = 'mb-0'>
Edit PDF
</h4>

<a href = 'registration_inquiries.php'

class = 'btn btn-primary btn-sm'>

Back

</a>

</div>

<div class = 'card-body'>

<form method = 'POST'
enctype = 'multipart/form-data'>

<!-- TITLE -->

<div class="mb-3">

    <label class="form-label">
        Category
    </label>

    <select name="category"
            class="form-control"
            required>

        <option value="Kathuria Techmech Leaflet"
        <?php if($data['category']=="Kathuria Techmech Leaflet") echo "selected"; ?>>

             Kathuria Techmech Leaflet

        </option>

        <option value="Ready Stock List"
        <?php if($data['category']=="Ready Stock List") echo "selected"; ?>>

            Ready Stock List

        </option>

        <option value="TC Rings Cooling Information"
        <?php if($data['category']=="TC Rings Cooling Information") echo "selected"; ?>>

            TC Rings Cooling Information

        </option>

        <option value="Other Information"
        <?php if($data['category']=="Other Information") echo "selected"; ?>>

             Other Information

        </option>

    </select>

</div>
<!-- IMAGE -->

<div class = 'mb-3'>

<label class = 'form-label'>
Old Image
</label>

<br>

<img src = "uploads/images/<?php echo $data['image']; ?>"
width = '100'
style = 'border-radius:10px;'>

</div>

<div class = 'mb-3'>

<label class = 'form-label'>
Change Image
</label>

<input type = 'file'
name = 'image'

class = 'form-control'>

</div>

<!-- PDF -->

<div class = 'mb-3'>

<label class = 'form-label'>
Change PDF
</label>

<input type = 'file'
name = 'pdf'

class = 'form-control'>

</div>

<!-- BUTTON -->

<button type = 'submit'
name = 'update'

class = 'btn btn-success'>

Update PDF

</button>

</form>

</div>

</div>

                </div>

            </div>

        </div>

        <?php include 'include/footer.php'; ?>

    </div>

</div>

<script src="js/jquery-3.6.0.js"></script>

<script src="libs/bootstrap/js/bootstrap.bundle.min.js"></script>

<script src="js/app.js"></script>
<script src="libs/toastr/js/toastr.min.js"></script>
<script>
    <?php if (isset($_SESSION['msg'])): ?>
        toastr.success(<?php echo json_encode($_SESSION['msg']); ?>);
        <?php unset($_SESSION['msg']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['errmsg'])): ?>
        toastr.error(<?php echo json_encode($_SESSION['errmsg']); ?>);
        <?php unset($_SESSION['errmsg']); ?>
    <?php endif; ?>
</script>
</body>
</html>