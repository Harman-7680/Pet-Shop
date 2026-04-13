<?php
$sql = "SELECT * FROM uploads";
$result = mysqli_query($conn, $sql);
?>

<style>
.fixed-image {
    width: 100%;
    height: 250px;
    object-fit: cover;
    border-radius: 1rem;
}

/* Horizontal scroll styles */
.scroll-row {
    display: flex;
    gap: 1rem;
    overflow-x: auto;
    padding-bottom: 1rem;
    scroll-snap-type: x mandatory;
}

.scroll-row::-webkit-scrollbar {
    height: 10px;
}

.scroll-row::-webkit-scrollbar-thumb {
    background: #ccc;
    border-radius: 10px;
}

.scroll-row .scroll-card {
    flex: 0 0 calc(25% - 1rem);
    /* 4 cards per row */
    scroll-snap-align: start;
}

@media (max-width: 992px) {
    .scroll-row .scroll-card {
        flex: 0 0 calc(50% - 1rem);
        /* 2 cards per row on tablet */
    }
}

@media (max-width: 576px) {
    .scroll-row .scroll-card {
        flex: 0 0 100%;
        /* 1 card per row on mobile */
    }
}
</style>

<section id="bestselling" class="my-5 overflow-hidden">
    <div class="container py-5 mb-5">
        <div class="section-header d-md-flex justify-content-between align-items-center mb-3">
            <h2 class="display-3 fw-normal">Best selling products</h2>
            <div>
                <a href="./auth/login.php" class="btn btn-outline-dark btn-lg text-uppercase fs-6 rounded-1">
                    Shop Now
                    <svg width="24" height="24" viewBox="0 0 24 24" class="mb-1">
                        <use xlink:href="#arrow-right"></use>
                    </svg>
                </a>
            </div>
        </div>

        <div class="scroll-row">
            <?php while ($product = mysqli_fetch_assoc($result)) : ?>
            <div class="scroll-card">
                <div class="card position-relative text-center border-0 h-100">
                    <!-- <a href="single-product.php?id=<?= $product['id'] ?>"> -->
                    <img src="./uploads/<?= htmlspecialchars($product['image']) ?>" class="fixed-image img-fluid"
                        alt="">
                    <!-- </a> -->
                    <div class="card-body p-2">
                        <h5 class="card-title mb-0">$<?= number_format($product['price'], 2) ?></h5>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>