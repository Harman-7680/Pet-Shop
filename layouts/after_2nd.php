<section id="foodies" class="my-5">
    <style>
    .fixed-image {
        width: 100%;
        height: 250px;
        object-fit: cover;
        border-radius: 1rem;
    }
    </style>
    <div class="container my-5 py-5">
        <div class="section-header d-md-flex justify-content-between align-items-center">
            <h2 class="display-3 fw-normal">PET CLOTHING</h2>
            <div>
                <?php if (!isset($_SESSION['id'])): ?>
                <a href="./auth/login.php" class="btn btn-outline-dark btn-lg text-uppercase fs-6 rounded-1">
                    shop now
                    <svg width="24" height="24" viewBox="0 0 24 24" class="mb-1">
                        <use xlink:href="#arrow-right"></use>
                    </svg>
                </a>
                <?php endif; ?>

            </div>
        </div>

        <div class="isotope-container row">
            <?php
            $sql = 'SELECT * FROM uploads WHERE category_id = 4';
            $result = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($result)) {
                $image = $row['image'];
                $price = $row['price'];
                ?>
            <div class="item col-md-4 col-lg-3 my-4">
                <div class="card position-relative">
                    <!-- <a href="single-product.php?id=<?php echo $row['id']; ?>"> -->
                    <img src="./uploads/<?php echo $image; ?>" class="fixed-image img-fluid" alt="">
                    <!-- </a> -->
                    <div class="card-body p-0">
                        <a href="single-product.php?id=<?php echo $row['id']; ?>">
                            <!-- <h3 class="card-title pt-4 m-0"><?php echo $title; ?></h3> -->
                        </a>
                        <div class="card-text">
                            <!-- Optional rating
                            <span class="rating secondary-font">
                                <iconify-icon icon="clarity:star-solid" class="text-primary"></iconify-icon>
                                ...
                                5.0
                            </span> -->
                            <h3 class="secondary-font text-primary">$<?php echo number_format($price, 2); ?></h3>

                            <div class="d-flex flex-wrap mt-3">
                                <?php if (isset($_SESSION['id'])): ?>
                                <a href="./user/add-to-cart.php?product_id=<?= $row['id'] ?>"
                                    class="btn btn-primary px-4 py-2 fw-bold">
                                    Add to Cart
                                </a>
                                <?php else: ?>
                                <a href="./auth/login.php" class="btn btn-primary px-4 py-2 fw-bold">
                                    Add to Cart
                                </a>
                                <?php endif; ?>

                                <a href="wishlist.php?id=<?php echo $row['id']; ?>"
                                    class="btn p-2 border rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px;">
                                    <iconify-icon icon="fluent:heart-28-filled" class="fs-5 text-danger">
                                    </iconify-icon>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>