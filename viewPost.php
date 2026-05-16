<?php require_once 'inc/header.php' ;


  if(!isset($_GET['id'])){
    header('location: index.php');
  }
    $id = $_GET['id'];
    
    $query = "SELECT * FROM posts WHERE id = ?";
    $stmt = mysqli_prepare($conn, $query);
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    
      
    $post = mysqli_fetch_assoc($result);




?>

    <!-- Page Content -->
    <div class="page-heading products-heading header-text">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="text-content">
              <h4><?= $languages['ViewPosts'] ?></h4>
              <h2>add new personal post</h2>
            </div>
          </div>
        </div>
      </div>
    </div>

    
    <div class="best-features about-features">
      <div class="container">
        <div class="row">
          <div class="col-md-12">
            <div class="section-heading">
              <h2>Our Background</h2>
            </div>

           <?php if(mysqli_num_rows($result) == 0){?>
           <div class="md 12">
            <img src='assets/images/404NotFound.png' alt='not found' class='img-fluid'>
           </div>
           <?php }else { ?>
          </div>
          <div class="col-md-6">
            <div class="right-image">
              <img src="assets/images/postImage/<?= $post['image'] ?>" alt="">
            </div>
          </div>
          <div class="col-md-6">
            <div class="left-content">
              <h4><?= $post['title'] ?></h4>
              <p><?= $post['body'] ?></p>
              
              <div class="d-flex justify-content-center">
                  <a href="editPost.php?id=<?= $post['id'] ?>" class="btn btn-success mr-3 "> edit post</a>
              
                  <a href="deletePost.php?id=<?= $post['id'] ?>" class="btn btn-danger "> delete post</a>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>
</div>

    <?php require_once 'inc/footer.php' ?>
