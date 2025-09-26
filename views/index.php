<?php include_once(BASE_PATH."views/inc/header.php") ?>
        <!-- Main Content-->
        <div class="container px-4 px-lg-5">
        <?php if(isset($_SESSION['register'])): ?>
                <h3 class="alert alert-info text-center"><?= $_SESSION['register']; ?></h3>
        <?php endif;?>
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7">
                    <h1 class="text-center"> <u>Top Doctors</u> </h1>
                    <?php foreach($doctors as $doc):?>
                    <!-- Post preview-->
                    <div class="post-preview">
                        <a href="<?= url("index.php?page=doc&id=".$doc['id'])?>">
                            <h2 class="post-title"><?= $doc['name'] ?></h2>
                            <h3 class="post-subtitle"><?= $doc['desc'] ?></h3>
                        </a>
                        <p class="post-meta">
                            Major
                            <a href="#!"><?= $doc['maj_name'] ?></a></a>
                            on <?= date("F d, Y"); ?>
                        </p>
                    </div>
                    <hr class="my-4"/>
                    <?php endforeach;?>
                    <div class="d-flex justify-content-end mb-4"><a class="btn btn-primary text-uppercase" href="<?= url("index.php?page=doctors"); ?>">All Doctors →</a></div>
                </div>
            </div>
        </div>
        
<?php
unset($_SESSION['register']);
include_once(BASE_PATH."views/inc/footer.php");
?>
