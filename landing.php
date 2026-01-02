<?php
require "session.php"
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Landig</title>

    <!-- Font Awesome Awal -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" />
    <!-- Font Awesome Akhir -->

    <!-- Font Googles Awal -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">
    <!-- Font Googles Akhir -->

    <!-- Bootsrap & CSS Awal -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="./CSS/admin.css">
    <link rel="stylesheet" href="./CSS/landing.css">
    <!-- Bootsrap & CSS Akhir -->
</head>

<body>

    <?php
    include "./inc/sidebar.php";
    ?>

    <div class="page-content">
        <?php
        include "./inc/menu-button.php";
        ?>
        <div class="main-content-landing">

            <div class="text-header">
                <h1>SMKN 12 JAKARTA</h1>
            </div>

            <div class="text-main">
                <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Accusantium enim tempore dolores ea deleniti impedit incidunt ipsum officia libero dolor dolore cupiditate magni, recusandae, asperiores eos quod nemo earum repellendus vel cum </p>
            </div>

            <div class="mt-5">
                <section class="py-5">
                    <div class="container">
                        <div class="row g-4 text-center">
                            <div class="col-md-4">
                                <div class="card stats-card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fa-solid fa-chalkboard-user fa-2x text-primary mb-2"></i>
                                        <h3 class="fw-bold display-6 mb-1" data-target="100">0</h3>
                                        <p class="text-muted mb-0">Guru Aktif</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card stats-card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fa-solid fa-award fa-2x text-warning mb-2"></i>
                                        <h3 class="fw-bold display-6 mb-1">
                                            <span class="accreditation-text" data-final="A">-</span>
                                        </h3>
                                        <p class="text-muted mb-0">Akreditasi</p>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="card stats-card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <i class="fa-solid fa-school fa-2x text-success mb-2"></i>
                                        <h3 class="fw-bold display-6 mb-1" data-target="4">0</h3>
                                        <p class="text-muted mb-0">Program Keahlian</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </div>

        <div class="footer-content">
            <footer class="py-2 text-white mt-1">
                <div class="copyright-content container text-center">
                    <small>© 2025 SMKN 12 Jakarta. Semua hak dilindungi.</small>
                </div>
            </footer>
        </div>
    </div>

</body>
<script src="./js/sidebar.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="./js/numbercount.js"></script>

</html>