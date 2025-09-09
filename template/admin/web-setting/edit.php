<?php

require_once(BASE_PATH . '/template/admin/layouts/header.php');

?>

<section class="pt-3 pb-1 mb-2 border-bottom">
    <h1 class="h5">Set Web Setting</h1>
</section>

<section class="row my-3">
    <section class="col-12">

        <form method="post" action="<?= url('admin/web-setting/update') ?>" enctype="multipart/form-data">
            <div class="form-group">
                <label for="title">Title</label>
                <input type="text" class="form-control" id="title" name="title" value="<?= $webSetting['title'] ?>" autofocus>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <input type="text" class="form-control" id="description" name="description" value="<?= $webSetting['description'] ?>" autofocus>
            </div>

            <div class="form-group">
                <label for="keywords">Keywords</label>
                <input type="text" class="form-control" id="keywords" name="keywords" value="<?= $webSetting['keywords'] ?>" autofocus>
            </div>

            <div class="form-group">
                <label for="keywords">Phone</label>
                <input type="text" class="form-control" id="phone" name="phone" value="<?= $webSetting['phone'] ?>" autofocus>
            </div>

            <div class="form-group">
                <label for="keywords">Email</label>
                <input type="text" class="form-control" id="email" name="email" value="<?= $webSetting['email'] ?>" autofocus>
            </div>

            <div class="form-group">
                <label for="keywords">Facebook</label>
                <input type="text" class="form-control" id="facebook" name="facebook" value="<?= $webSetting['facebook'] ?>" autofocus>
            </div>

            <div class="form-group">
                <label for="keywords">Twitter</label>
                <input type="text" class="form-control" id="twitter" name="twitter" value="<?= $webSetting['twitter'] ?>" autofocus>
            </div>

            <div class="form-group">
                <label for="keywords">Dribbble</label>
                <input type="text" class="form-control" id="dribbble" name="dribbble" value="<?= $webSetting['dribbble'] ?>" autofocus>
            </div>

            <div class="form-group">
                <label for="keywords">Behance</label>
                <input type="text" class="form-control" id="behance" name="behance" value="<?= $webSetting['behance'] ?>" autofocus>
            </div>

            <hr />
            <div class="form-group">

                <img style="width: 100px;" src="<?= asset($webSetting['logo']) ?>" alt="">
                <br/>
                <label for="logo">Logo</label>
                <input type="file" id="logo" name="logo" class="form-control-file" autofocus>
            </div>
            <hr />
            <div class="form-group">

                <img style="width: 100px;" src="<?= asset($webSetting['icon']) ?>" alt="">
                <br/>

                <label for="icon">Icon</label>
                <input type="file" id="icon" name="icon" class="form-control-file" autofocus>
            </div>
            <hr/>
            <button type="submit" class="btn btn-primary btn-sm">set</button>
        </form>
    </section>
</section>


<?php

require_once(BASE_PATH . '/template/admin/layouts/footer.php');

?>