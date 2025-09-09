<div class="col-lg-4">
                    <div class="sidebars-area">
                        <div class="single-sidebar-widget editors-pick-widget">
                            <h6 class="title">انتخاب سردبیر</h6>
                            <?php if(isset($topSelectedPosts[0])){ ?>
                            <div class="editors-pick-post">
                                <div class="feature-img-wrap relative">
                                    <div class="feature-img relative">
                                        <div class="overlay overlay-bg"></div>
                                        <img class="img-fluid" src="<?= asset($topSelectedPosts[0]['image']) ?>" alt="">
                                    </div>
                                    <ul class="tags">
                                        <li><a href="<?= url('show-category/' . $topSelectedPosts[0]['cat_id']) ?>"><?= $topSelectedPosts[0]['category'] ?></a></li>
                                    </ul>
                                </div>
                                <div class="details">
                                    <a href="<?= url('show-post/' . $topSelectedPosts[0]['id']) ?>">
                                        <h4 class="mt-20"><?= $topSelectedPosts[0]['title'] ?></h4>
                                    </a>
                                    <ul class="meta">
                                        <li><a href="#"><span class="lnr lnr-user"> <?= $topSelectedPosts[0]['username'] ?></span></a></li>
                                        <li><a href="#"><span class="lnr lnr-calendar-full"> <?=jalaliDate($topSelectedPosts[0]['created_at']) ?></span></a></li>
                                        <li><a href="#"><span class="lnr lnr-bubble"> <?= $topSelectedPosts[0]['comment_count'] ?></span></a></li>
                                    </ul>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <?php if(!empty($sidebarBanner)){ ?>
                        <div class="single-sidebar-widget ads-widget">
                            <a href="<?= $sidebarBanner['url'] ?>" target="_blank">
                                <img class="img-fluid" src="<?= asset($sidebarBanner['image']) ?>" alt="<?= $sidebarBanner['url'] ?>">
                            </a>
                        </div>
                        <?php } ?>
                        <div class="single-sidebar-widget most-popular-widget">
                            <h6 class="title">پر بحث ترین ها</h6>
                            <?php foreach($mostCommentPosts as $mostCommentPost){ ?>
                            <div class="single-list flex-row d-flex">
                                <div class="thumb">
                                    <img class="sidebar_image_most-Comment" src="<?= asset($mostCommentPost['image']) ?>" alt="">
                                </div>
                                <div class="details">
                                    <a href="<?= url('show-post/' . $mostCommentPost['id']) ?>">
                                        <h6><?= $mostCommentPost['title'] ?></h6>
                                    </a>
                                    <ul class="meta">
                                        <li><a href="#"><span class="lnr lnr-calendar-full"> <?=jalaliDate($mostCommentPost['created_at']) ?></span></a></li>
                                        <li><a href="#"><span class="lnr lnr-bubble"> <?= $mostCommentPost['comment_count'] ?></span></a></li>
                                    </ul>
                                </div>
                            </div>
                            <?php } ?>
                        </div>

                    </div>
                </div>