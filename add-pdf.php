<?php

if (!isset($_SESSION)) {
    session_start();
}

require '../config/config.php';

require 'functions/authentication.php';

$db = new dbClass();

$auth = new AdminManager();

$auth->checkSession();

if (isset($_POST['submit'])) {

    $category = $_POST['category'];

    // IMAGE

    $image = time() . '_' . $_FILES['image']['name'];

    $tmpImage = $_FILES['image']['tmp_name'];

    move_uploaded_file(
        $tmpImage,
        "uploads/images/" . $image
    );

    // PDF

    $pdf = time() . '_' . $_FILES['pdf']['name'];

    $tmpPdf = $_FILES['pdf']['tmp_name'];

    move_uploaded_file(
        $tmpPdf,
        "uploads/pdfs/" . $pdf
    );

    // INSERT QUERY

    $slug = $db->slug($category);

    $query = "INSERT INTO pdf_items
              (category, slug, image, pdf_file, status)
              VALUES
              (:category, :slug, :image, :pdf_file, :status)";

    $params = [

        ':category' => $category,
        ':slug' => $slug,
        ':image' => $image,
        ':pdf_file' => $pdf,
        ':status' => 1

    ];

    $insert = $db->insertData($query, $params);

    if ($insert) {

        $_SESSION['msg'] = 'PDF added successfully.';

        header("Location: registration_inquiries.php");

        exit;

    } else {

        $_SESSION['errmsg'] = 'Insert Failed.';

        header("Location: registration_inquiries.php");

        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en" dir="ltr" data-startbar="light" data-bs-theme="light">

<head>

    <meta charset="utf-8">

    <title>Add PDF</title>

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <link href="css/bootstrap.min.css"
          rel="stylesheet"
          type="text/css" />

    <link href="css/icons.min.css"
          rel="stylesheet"
          type="text/css" />

    <link href="libs/toastr/css/toastr.min.css"
          rel="stylesheet"
          type="text/css" />

    <link href="css/app.min.css"
          rel="stylesheet"
          type="text/css" />

    <link rel="stylesheet"
          href="https://cdnjs.cloudflare.com/ajax/libs/icofont/1.0.1/css/icofont.min.css">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/gh/iconoir-icons/iconoir@main/css/iconoir.css">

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

                    <div class="card  border-0">

                        <div class="card-header d-flex justify-content-between align-items-center">

                            <h4 class="mb-0">
                                Add PDF
                            </h4>

                            <a href="registration_inquiries.php"
                               class="btn btn-primary btn-sm">

                                Back

                            </a>

                        </div>

                        <div class="card-body">

                            <form method="POST"
                                  enctype="multipart/form-data">

                                <!-- CATEGORY -->

                                <div class="mb-3">

                                    <label class="form-label">
                                        Category
                                    </label>

                                    <select name="category"
                                            class="form-control"
                                            required>

                                        <option value="Kathuria Techmech Leaflet">
                                            Kathuria Techmech Leaflet
                                        </option>

                                        <option value="Ready Stock List">
                                            Ready Stock List
                                        </option>

                                        <option value="TC Rings Cooling Information">
                                            TC Rings Cooling Information
                                        </option>

                                        <option value="Other Information">
                                            Other Information
                                        </option>

                                    </select>

                                </div>

                                <!-- IMAGE -->

                                <div class="mb-3">

                                    <label class="form-label">
                                        Image
                                    </label>

                                    <input type="file"
                                           name="image"
                                           class="form-control"
                                           required>

                                </div>

                                <!-- PDF -->

                                <div class="mb-3">

                                    <label class="form-label">
                                        PDF
                                    </label>

                                    <input type="file"
                                           name="pdf"
                                           class="form-control"
                                           required>

                                </div>

                                <!-- BUTTON -->

                                <button type="submit"
                                        name="submit"
                                        class="btn btn-primary">

                                    Save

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