<?php include_once(BASE_PATH."views/inc/header.php") ?>  
  <div class="container">
        <div class="row">
            <div class="col-8 mx-auto my-5">
                <h2 class="border p-2 my-2 text-center" >Login Page</h2>
                <form action= "index.php?page=login" method="POST" class="border p-3">
                <div class="form-group p-2 my-1">
                    <label for="username"> Email : </label>
                    <input type="text" name="username" class="form-control" id="username">
                </div>
                <div class="form-group p-2 my-1">
                    <label for="password"> Password :</label>
                    <input type="password" name="password" class="form-control" id="password">
                </div>
                <div class="form-group p-2 my-1">
                    <input type="submit" value="Login" class="form-control bg-success text-white" name="send">
                </div>
                </form>
            </div>
        </div>
    </div>
<?php include_once(BASE_PATH."views/inc/footer.php") ?>