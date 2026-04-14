<!DOCTYPE html>
<html lang="en-US">

<head>
  <?php include __DIR__ . '/include/meta-header.php' ?>
  <?php
  // $uri_path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
  // $uri_segments = explode('/', $uri_path);
  $slug = $_GET['id'];
  $articleData = getArticleById($slug);
  $article = $articleData['data'];
  ?>
  <?php if ($slug) { ?>

    <!-- this if condition for inner blog page -->
    <title><?= $article['meta_title'] ?></title>
    <meta name="description" content="<?= $article['meta_description'] ?>">
    <meta name="keywords" content="<?= $article['tags'] ?>">
    <meta name="author" content="<?= $article['user']['name'] ?>">
    <link rel="canonical" href="https://www.digitdesignstudios.com/blog/<?= $slug ?>" />
    <link rel="import stylesheet" href="https://fonts.googleapis.com/css2?family=Allison&family=Hind:wght@300;400;500;600;700&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap">
    <!-- header -->
    <?php include __DIR__ . '/include/main-header.php' ?>

    <!-- Start Blog Detail Page -->

    <!-- breadcrumb -->
    <!-- <section class="custom-breadcrumb detailPage-breadcrumb">
      <div class="container-xl">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb custom-breadcrumb">
            <li class="breadcrumb-item">
              <a href="/"></a>
            </li>
            <li class="breadcrumb-item" aria-current="page">
              <a href="/blog">Blog</a>
            </li>
            
          </ol>
        </nav>
      </div>
    </section> -->
    <section class="realtive-class brdcrme">
      <div class="container">
        <div class="row">
          <div class="col-lg-12 col-md-12">
            <div class="content-incred">
              <ul>
                <li><a href="/"><?= SITE_NAME_TEXT ?></a></li>
                <li><a href="/blog">Blog</a></li>
                <li class="breadcrumb-item active" aria-current="page"><?= $article['title'] ?></li>
              </ul>
            </div>
          </div>
        </div>
      </div>
    </section>
    <div class="article-wrapper">
      <div class="container">
        <article class="blog-details">
          <div class="post-info">
            <div class="img-container">
              <img class="img-fluid" src="<?= CRM_URL . "/files/articles/" . $article['image'] ?>" alt="">
              <div class="image-overlay-content">
                <h4 class="image-content">
                  <?= $article['title'] ?>
                </h4>
                <div class="image-content-box text-right">
                  <!-- <a href="index.php" class="box-logo"> -->
                  <img src="../images/blog-logo.png" class="content-img" alt="">
                  <!-- </a> -->
                </div>
              </div>
            </div>
            <div class="arti-bx">
              <h5 class="articl-titl">
                <?= $article['title'] ?>
              </h5>
              <!-- <div class="name-month">
                <a href="javascript:;">
                  <i>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-person" viewBox="0 0 16 16">
                      <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10z" />
                    </svg>
                  </i>
                  <i>
                    <!!?= $article['user']['name'] ?>
                  </i>
                </a>
                <a href="javascript:;">
                  <i>
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" class="bi bi-calendar3" viewBox="0 0 16 16">
                      <path d="M14 0H2a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2zM1 3.857C1 3.384 1.448 3 2 3h12c.552 0 1 .384 1 .857v10.286c0 .473-.448.857-1 .857H2c-.552 0-1-.384-1-.857V3.857z" />
                      <path d="M6.5 7a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm-9 3a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2zm3 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2z" />
                    </svg>
                  </i>
                  <i>
                    <!!?= date("jS F Y", strtotime($article['created_at'])); ?>
                  </i>
                </a>
              </div> -->
              <p> <?= $article['article'] ?></p>
            </div>
          </div>
        </article>
      </div>
    </div>
    <!-- End Blog Detail Page -->
    <?php include __DIR__ . '/include/footer.php' ?>

  <?php } else { ?>

    <?php
    $articles = getCategoriesArticles();
    ?>

    <title>Blog, Editing, & Proofreading</title>
    <meta name="description" content="Want to become a successful author or writer? Tips and facts on writing and ghostwriting. Explore Now!">
    <meta name="Keywords" content="book, book writing,ebook formatting, ghost writing, online text editor, ghost book writing, writing, book authors,online writing tool, writing book, book editor, ebook publishing, collaborative writing, online book publishing.">
    <link rel="canonical" href="https://www.digitdesignstudios.com/blog" />
    <link rel="import stylesheet" href="https://fonts.googleapis.com/css2?family=Allison&family=Hind:wght@300;400;500;600;700&family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap">

    <?php $currentPage = 'blog'; ?>

    <!-- header -->
    <?php include __DIR__ . '/include/main-header.php' ?>
    <!-- Start Single Blog Page -->

    <!--inner page banner  -->
    <!-- <section class="bannermm" style="background: url(images/blog-banner.jpg) no-repeat top center; background-size:cover;">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 col-md-6 col-sm-12">
            <div class="leftcont-ban">
              <h1 class="montfont"><span>Blog </span></h1>
              <p>Experience the industry's best deals with Web neons.</p>
              <a class="montfont fixedfomrclick popup-open" href="javascript:;" title="">Start Your Project <i class="sprite btnarow"></i></a>
            </div>
          </div>
        </div>
      </div>
    </section> -->
    <section class="top-slider">
      <div class="container-fluid">
        <div class="slider-wraper">

          <div class="item blog-grid packagesbranding-2">
          <?php foreach ($articles['articleData'] as $article) { ?>
                <div class="item col-md-3 col-lg-3 p-0 blog-wraper">
                  <a href="/blog/<?= $article['slug'] ?>" class="news-content-block content-block">
                    <div class="img-container">
                      <img src="<?= CRM_URL . "/files/articles/" . $article['image'] ?>" alt="">
                    </div>
                    <div class="title-p">
                      <h5 class="equalHeight">
                        <span class="content-block__sub-title">
                          <?= date("jS F Y", strtotime($article['created_at'])); ?></span>
                        <?= $article['title'] ?>
                      </h5>
                    </div>
                  </a>
                </div>
              <?php } ?>
          </div>
        </div>
      </div>
    </section>

    <section class="blog-detail">
      <div class="container">
        <div class="blog-by-category section-padding">
          <div class="blog-grid  equalHeightWrapper">
            <div class="row">
              <?php foreach ($articles['articleData'] as $article) { ?>
                <div class="item col-md-12 col-lg-12 p-0 blog-wraper">
                  <a href="/blog/<?= $article['slug'] ?>" class="news-content-block content-block">
                    <div class="img-container">
                      <img src="<?= CRM_URL . "/files/articles/" . $article['image'] ?>" alt="">
                      <!-- <div class="image-overlay-content">
                        <h4 class="image-content">
                          <?= $article['title'] ?>
                        </h4>
                        <div class="image-content-box text-right">
                          <a href="index.php" class="box-logo">
                          <img src="images/blog-logo.png" class="content-img" alt="">
                          </a>
                        </div>
                      </div> -->
                    </div>
                    <div class="title-p">
                      <h5 class="equalHeight">
                        <span class="content-block__sub-title">
                          <?= date("jS F Y", strtotime($article['created_at'])); ?></span>
                        <?= $article['title'] ?>
                      </h5>
                      <?php $articleData = getArticleById($article['slug']); ?>
                      <p><?= substr_replace($articleData['data']['article'], "", 470); ?></p>
                    </div>
                  </a>
                </div>
              <?php } ?>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- End Single Blog Page -->
    <?php include __DIR__ . '/include/footer.php' ?>

  <?php } ?>