<?php

require_once(BASE_PATH . '/template/admin/layouts/header.php');

?>


<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h5"><i class="fas fa-newspaper"></i> Website Setting</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <a role="button" href="<?= url('admin/web-setting/edit') ?>" class="btn btn-sm btn-success">set web setting</a>
    </div>
</div>
<section class="table-responsive">
    <table class="table table-striped table-sm">
        <caption>Website setting</caption>
        <thead>
            <tr>
                <th>name</th>
                <th>info</th>
            </tr>
        </thead>
        <tbody>

                <tr>
                    <td>title</td>
                    <td>
                    <?= $webSetting['title'] ?>
                    </td>
                </tr>
                <tr>
                    <td>description</td>
                    <td>
                    <?= $webSetting['description'] ?>
                    </td>
                </tr>
                <tr>
                    <td>key words</td>
                    <td>
                    <?= $webSetting['keywords'] ?>
                    </td>
                </tr>
                <tr>
                    <td>Phone</td>
                    <td>
                    <?= $webSetting['phone'] ?>
                    </td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td>
                    <?= $webSetting['email'] ?>
                    </td>
                </tr>
                <tr>
                    <td>facebook</td>
                    <td>
                    <?= $webSetting['facebook'] ?>
                    </td>
                </tr>
                <tr>
                    <td>twitter</td>
                    <td>
                    <?= $webSetting['twitter'] ?>
                    </td>
                </tr>
                <tr>
                    <td>dribbble</td>
                    <td>
                    <?= $webSetting['dribbble'] ?>
                    </td>
                </tr>
                <tr>
                    <td>behance</td>
                    <td>
                    <?= $webSetting['behance'] ?>
                    </td>
                </tr>
                <tr>
                    <td>Logo</td>
                    <td><img src="<?= asset($webSetting['logo']) ?>" alt="" width="100px" height="100px"></td>
                </tr>
                <tr>
                    <td>Icon</td>
                    <td><img src="<?= asset($webSetting['icon']) ?>" alt="" width="100px" height="100px"> </td>
                </tr>

        </tbody>
    </table>
</section>


<?php

require_once(BASE_PATH . '/template/admin/layouts/footer.php');

?>