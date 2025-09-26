<?php
session_start();
include_once(BASE_PATH."views/inc/header.php");
?>
        <!-- Main Content-->
        <div class="container px-4 px-lg-5">
 
            <div class="row gx-4 gx-lg-5 justify-content-center">
                <div class="col-md-10 col-lg-8 col-xl-7 text-center">
                    <?php foreach($majors as $major): ?>
                        <a href="<?php echo url("index.php?page=doctors&major=".$major['id']); ?>" class="border p-2 mx-2 <?= activeLink($active_id , $major['id']);?>"><?= $major['name'];?></a>
                    <?php endforeach; ?>
                </div>
                <h class="col-md-10 col-lg-8 col-xl-7">
                    <?php if(count($doctors)): ?>
                    <?php foreach($doctors as $doctor):?>
                    <!-- doctor preview-->
                    <div class="post-preview">
                        <a href="<?= url("index.php?page=doc&id=".$doctor['id'])?>">
                            <h2 class="post-title"><?= $doctor['name'] ?></h2>
                            <h3 class="post-subtitle"><?= $doctor['desc'] ?></h3>
                        </a>
                        <p class="post-meta">
                            Category
                            <a href="#!">  
                                <?= $doctor['maj_name']?>
                            
                            </a>
                            on <?= date("F d, Y"); ?>
                        </p>
                    </div>
                    <hr class="my-4"/>
                    <?php endforeach;?>
                    <?php else:?>
                  <h3 class="text-center border p-3 my-3 text-info">No doctors Found</h3>
                  <?php endif;?>
                </h>
            </div>
        </div>
        
<?php

include_once(BASE_PATH."views/inc/footer.php");
?>
