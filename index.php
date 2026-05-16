<?php require_once 'inc/header.php'

;


$numPostQuery = "SELECT COUNT(id) AS total FROM posts";
$resQuery = mysqli_query($conn, $numPostQuery);
$totalPosts = mysqli_fetch_assoc($resQuery)['total'];

if (isset($_GET['page'])) {
  $page = $_GET['page'];
} else {
  $page = 1;
}

$limit = 3;
$offset = ($page - 1) * $limit;

$numOfPages = ceil($totalPosts / $limit);

if ($page < 1) {
  header('Location: index.php?page=1');
  exit();
} else if ($page > $numOfPages) {
  header("Location: index.php?page=$numOfPages");
  exit();
}




$query = "SELECT * FROM posts LIMIT $limit OFFSET $offset";
$result = mysqli_query($conn, $query);
$posts = mysqli_fetch_all($result, MYSQLI_ASSOC);











?>
<!-- Page Content -->
<!-- Banner Starts Here -->
<div class="banner header-text">
  <div class="owl-banner owl-carousel">
    <div class="banner-item-01">
      <div class="text-content">
        <!-- <h4>Best Offer</h4> -->
        <!-- <h2>New Arrivals On Sale</h2> -->
      </div>
    </div>
    <div class="banner-item-02">
      <div class="text-content">
        <!-- <h4>Flash Deals</h4> -->
        <!-- <h2>Get your best products</h2> -->
      </div>
    </div>
    <div class="banner-item-03">
      <div class="text-content">
        <!-- <h4>Last Minute</h4> -->
        <!-- <h2>Grab last minute deals</h2> -->
      </div>
    </div>
  </div>
</div>
<!-- Banner Ends Here -->

<?php echo "<h2 class='text-center'>Welcome $userName To Your Blog</h2>" ?>
<br>
<?php if (isset($_SESSION['success'])) : ?>
  <div class="alert alert-success">
    <?php echo $_SESSION['success'] ?>
  </div>
  <?php unset($_SESSION['success']) ?>
<?php endif; ?>

<div class="latest-products">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <div class="section-heading">
          <h2>Latest Posts</h2>
          <!-- <a href="products.html">view all products <i class="fa fa-angle-right"></i></a> -->
        </div>
      </div>


      <?php foreach ($posts as $post) : ?>
        <div class="col-md-4">
          <div class="product-item">
            <a href="#"><img src="assets/images/postImage/<?= $post['image'] ?>" alt=""></a>
            <div class="down-content">
              <a href="#">
                <h4><?= $post['title'] ?></h4>
              </a>
              <h6><?= $post['created_at'] ?></h6>
              <p style="overflow: hidden;"> <?= $post['body'] ?></p>

              <div class="d-flex justify-content-end">
                <a href="viewPost.php?id=<?= $post['id'] ?>" class="btn btn-info "> view</a>
              </div>

            </div>
          </div>
        </div>
      <?php endforeach; ?>

        <nav aria-label="Page navigation example" class="mx-auto">
          <ul class="pagination justify-content-center  ">
  
            <li class="page-item <?= ($page <= 1) ? 'disabled' : 'active' ?>">
              <a class="page-link" href="index.php?page=<?= $page - 1 ?>">Previous</a>
            </li>
  
            <?php for ($i = 1; $i <= $numOfPages; $i++) : ?>
              <li class="page-item <?= ($page == $i) ? 'active' : '' ?>">
                <a class="page-link" href="index.php?page=<?= $i ?>"><?= $i ?></a>
              </li>
            <?php endfor; ?> 
            
  
            <li class="page-item <?= ($page == $numOfPages) ? 'disabled' : 'active' ?>">
              <a class="page-link " href="index.php?page=<?= $page + 1 ?>">Next</a>
            </li>
          </ul>
        </nav>
        





    </div>
  </div>
</div>



<?php require_once 'inc/footer.php' ?>