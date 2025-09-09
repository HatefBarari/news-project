<?php
require_once BASE_PATH . '/template/app/layouts/header.php';
?>


<div class="site-main-container">
    <!-- Start top-post Area -->
    <section class="top-post-area pt-10">
        <div class="container no-padding">
            <div class="row">
                <div class="col-lg-12">
                    <div class="hero-nav-area">
                        <h1 class="text-white">اخبار مرتبط با:  <?= $searchTerm ?></h1>

                    </div>
                </div>
                <?php if (!empty($breakingNews)) { ?>
                    <div class="col-lg-12">
                        <div class="news-tracker-wrap">
                            <h6><span>خبر فوری:</span> <a href="<?= url('show-post/' . $breakingNews['id']) ?>"><?= $breakingNews['title'] ?></a></h6>
                        </div>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
    <!-- End top-post Area -->
    <!-- Start latest-post Area -->
    <section class="latest-post-area pb-120">
        <div class="container no-padding">
            <div class="row">
                <div class="col-lg-8 post-list">
                    <!-- Start latest-post Area -->
                    <div class="latest-post-wrap">
                        <h4 class="cat-title">اخبار مرتبط</h4>
                        <?php foreach ($searching as $search) { ?>
                            <div class="single-latest-post row align-items-center">
                                <div class="col-lg-5 post-left">
                                    <div class="feature-img relative">
                                        <div class="overlay overlay-bg"></div>
                                        <img class="img-fluid" src="<?= asset($search['image']) ?>" alt="">
                                    </div>
                                    <ul class="tags">
                                        <li><a href="#"><?= $search['category'] ?></li>
                                    </ul>
                                </div>
                                <div class="col-lg-7 post-right">
                                    <a href="<?= url('show-post/' . $search['id']) ?>">
                                        <h4><?= $search['title'] ?></h4>
                                    </a>
                                    <ul class="meta">
                                        <li><a href="#"><span class="lnr lnr-user"></span> <?= $search['username'] ?></a></li>
                                        <li><a href="#"><span class="lnr lnr-calendar-full"> <?= jalaliDate($search['created_at']) ?></span></a></li>
                                        <li><a href="#"><span class="lnr lnr-bubble"> <?= $search['comment_count'] ?></span></a></li>
                                    </ul>
                                    <p class="excert">
                                            <?= $search['summary'] ?>
                                        </p>
                                </div>
                            </div>

                        <?php } ?>

                    </div>
                    <!-- End latest-post Area -->
                    <?php if(!empty($bodyBanner)){ ?>
                    <div class="col-lg-12 ad-widget-wrap mt-30 mb-30">
                        <a href="<?= $bodyBanner['url'] ?>" target="_blank">
                            <img class="img-fluid" src="<?= asset($bodyBanner['image']) ?>" alt="<?= $bodyBanner['url'] ?>">
                        </a>
                    </div>
                    <?php } ?>
                    <!-- End banner-ads Area -->
                    <!-- Start popular-post Area -->
                    <div class="popular-post-wrap">
                        <h4 class="title">اخبار پربازدید</h4>
                        <?php if (isset($popularPosts[0])) { ?>
                            <div class="feature-post relative">
                                <div class="feature-img relative">
                                    <div class="overlay overlay-bg"></div>
                                    <img class="img-fluid" src="<?= asset($popularPosts[0]['image']) ?>" alt="">
                                </div>
                                <div class="details">
                                    <ul class="tags">
                                        <li><a href="#"><?= $popularPosts[0]['category'] ?></a></li>
                                    </ul>
                                    <a href="<?= url('show-post/' . $popularPosts[0]['id']) ?>">
                                        <h3><?= $popularPosts[0]['title'] ?></h3>
                                    </a>
                                    <ul class="meta">
                                        <li><a href="#"><span class="lnr lnr-user"></span> <?= $popularPosts[0]['username'] ?></a></li>
                                        <li><a href="#"><span class="lnr lnr-calendar-full"> <?= jalaliDate($popularPosts[0]['created_at']) ?></span></a></li>
                                        <li><a href="#"><span class="lnr lnr-bubble"> <?= $popularPosts[0]['comment_count'] ?></span></a></li>
                                    </ul>
                                    <p class="excert">
                                            <?= $popularPosts[0]['summary'] ?>
                                        </p>
                                </div>
                            </div>
                        <?php } ?>
                        <div class="row mt-20 medium-gutters">
                            <?php if (isset($popularPosts[1])) { ?>

                                <div class="col-lg-6 single-popular-post">
                                    <div class="feature-img-wrap relative">
                                        <div class="feature-img relative">
                                            <div class="overlay overlay-bg"></div>
                                            <img class="img-fluid" src="<?= asset($popularPosts[1]['image']) ?>" alt="">
                                        </div>
                                        <ul class="tags">
                                            <li><a href="#"><?= $popularPosts[1]['category'] ?></a></li>
                                        </ul>
                                    </div>
                                    <div class="details">
                                        <a href="<?= url('show-post/' . $popularPosts[1]['id']) ?>">
                                            <h4><?= $popularPosts[1]['title'] ?></h4>
                                        </a>
                                        <ul class="meta">
                                            <li><a href="#"><span class="lnr lnr-user"></span> <?= $popularPosts[1]['username'] ?></a></li>
                                            <li><a href="#"><span class="lnr lnr-calendar-full"> <?= jalaliDate($popularPosts[1]['created_at']) ?></span></a></li>
                                            <li><a href="#"><span class="lnr lnr-bubble"> <?= $popularPosts[1]['comment_count'] ?></span></a></li>
                                        </ul>
                                        <p class="excert">
                                            <?= $popularPosts[1]['summary'] ?>
                                        </p>
                                    </div>
                                </div>
                            <?php }
                            if (isset($popularPosts[2])) {
                            ?>
                                <div class="col-lg-6 single-popular-post">
                                    <div class="feature-img-wrap relative">
                                        <div class="feature-img relative">
                                            <div class="overlay overlay-bg"></div>
                                            <img class="img-fluid" src="<?= asset($popularPosts[2]['image']) ?>" alt="">
                                        </div>
                                        <ul class="tags">
                                            <li><a href="<?= url('show-post/' . $popularPosts[2]['id']) ?>"><?= $popularPosts[2]['category'] ?></a></li>
                                        </ul>
                                    </div>
                                    <div class="details">
                                        <a href="image-post.html">
                                            <h4><?= $popularPosts[2]['title'] ?></h4>
                                        </a>
                                        <ul class="meta">
                                            <li><a href="#"><span class="lnr lnr-user"></span> <?= $popularPosts[2]['username'] ?></a></li>
                                            <li><a href="#"><span class="lnr lnr-calendar-full"> <?= jalaliDate($popularPosts[2]['created_at']) ?></span></a></li>
                                            <li><a href="#"><span class="lnr lnr-bubble"> <?= $popularPosts[2]['comment_count'] ?></span></a></li>
                                        </ul>
                                        <p class="excert">
                                            <?= $popularPosts[2]['summary'] ?>
                                        </p>
                                    </div>
                                </div>
                            <?php
                            } ?>
                        </div>
                    </div>
                    <!-- End popular-post Area -->
                </div>

                <?php
                require_once BASE_PATH . '/template/app/layouts/sidebar.php';
                ?>
            </div>
        </div>
    </section>
    <!-- End latest-post Area -->
</div>




<?php
require_once BASE_PATH . '/template/app/layouts/footer.php';
?>