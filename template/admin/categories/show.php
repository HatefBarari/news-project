<?php

require_once(BASE_PATH . '/template/admin/layouts/header.php');

?>

<section class="pt-3 pb-1 mb-2 border-bottom">
    <h1 class="h5">Show Category</h1>
</section>
<section class="row my-3">
    <?php foreach ($categories as $category) { ?>
    <section class="col-12">
        <h1 class="h4 border-bottom"><?= $category['name'] ?></h1>
    </section>
    <?php } ?>
</section>


<?php

require_once(BASE_PATH . '/template/admin/layouts/footer.php');

?>