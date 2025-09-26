<?php include_once(BASE_PATH . "views/inc/header.php"); ?>

<!-- Main Content -->
<div class="container px-4 px-lg-5">
    <div class="row gx-4 gx-lg-5 justify-content-center">
        <div class="col-md-10 col-lg-8 col-xl-7">
            <?php if (isset($_SESSION['success'])): ?>
                <h3 class="alert alert-info text-center"><?= $_SESSION['success']; ?></h3>
                <?php unset($_SESSION['success']); // Unset success message immediately after displaying ?>
            <?php endif; ?>

            <!-- Post preview -->
            <div class="post-preview">
                <h2 class="post-title"><?= htmlspecialchars($doc['name']); ?></h2>
                <h5 class="post-subtitle"><?= htmlspecialchars($doc['desc']); ?></h5>
                <div>
                    <?= nl2br(htmlspecialchars($doc['desc'])); ?>
                </div>
                <hr>
                <p class="post-meta">
                    Posted by
                    <a href="#!">Start Bootstrap</a>
                    on <?= date("F d, Y"); ?>
                </p>
            </div>

            <!-- Appointment Form -->
            <div class="container mt-5">
                <div class="row justify-content-center">
                    <div class="col-lg-12 col-md-8">
                        <div class="card">
                            <div class="card-header bg-primary text-white text-center">
                                <h3>Book an Appointment</h3>
                            </div>
                            <div class="card-body">
                                <form method="post" action="index.php?page=book">
                                    <div class="mb-3">
                                        <label for="name" class="form-label">Name</label>
                                        <input type="text" name="name" class="form-control" id="name" placeholder="Enter your name" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="phone" class="form-label">Phone</label>
                                        <input type="tel" name="phone" class="form-control" id="phone" placeholder="Enter your phone number" required>
                                    </div>
                                    <div class="mb-3">
                                        <label for="email" class="form-label">Email</label>
                                        <input type="email" name="email" class="form-control" id="email" placeholder="Enter your email" required>
                                    </div>
                                    <button type="submit" name="submit" class="btn btn-primary w-100">Submit</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div> <!-- End column -->
    </div> <!-- End row -->
</div> <!-- End container -->

<?php include_once(BASE_PATH . "views/inc/footer.php"); ?>
