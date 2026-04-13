<style>
.fixed-image {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-radius: 1rem;
}
</style>

<section id="foodies" class="my-5">
    <div class="container my-5 py-5">
        <div class="section-header d-md-flex justify-content-between align-items-center mb-4">
            <h2 class="display-3 fw-normal">Foodies</h2>
            <?php if (!isset($_SESSION['id'])): ?>
            <a href="./auth/login.php" class="btn btn-outline-dark btn-lg text-uppercase fs-6 rounded-1">
                Shop Now
                <svg width="24" height="24" viewBox="0 0 24 24" class="mb-1">
                    <use xlink:href="#arrow-right"></use>
                </svg>
            </a>
            <?php endif; ?>
        </div>

        <div class="isotope-container row">
            <?php
            $sql = 'SELECT * FROM uploads WHERE category_id = 3';
            $result = mysqli_query($conn, $sql);

            while ($row = mysqli_fetch_assoc($result)):
                $image = $row['image'];
                $price = $row['price'];
                $id = $row['id'];
                ?>
            <div class="item food col-md-4 col-lg-3 my-4">
                <div class="card position-relative">
                    <!-- <a href="single-product.php?id=<?= $id; ?>"> -->
                    <img src="./uploads/<?= $image; ?>" class="fixed-image img-fluid" alt="Food Product">
                    </a>
                    <div class="card-body p-0">
                        <div class="card-text p-3">
                            <h3 class="secondary-font text-primary mb-3">$<?= number_format($price, 2); ?></h3>
                            <div class="d-flex flex-wrap align-items-center gap-3">
                                <a href="<?= isset($_SESSION['id']) ? './user/add-to-cart.php?product_id=' . $id : './auth/login.php'; ?>"
                                    class="btn btn-primary px-4 py-2 fw-bold">
                                    Add to Cart
                                </a>

                                <a href="wishlist.php?id=<?= $id; ?>"
                                    class="btn p-2 border rounded-circle d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px;">
                                    <iconify-icon icon="fluent:heart-28-filled" class="fs-5 text-danger"></iconify-icon>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>