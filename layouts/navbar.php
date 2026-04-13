<div class="container">
    <nav class="main-menu d-flex navbar navbar-expand-lg">
        <button class="navbar-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#offcanvasNavbar"
            aria-controls="offcanvasNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasNavbar">
            <div class="offcanvas-header justify-content-center">
                <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
            </div>

            <div class="offcanvas-body justify-content-between">
                <?php if (!$logged_in && $currentPage === 'index.php') { ?>
                <form method="GET" action="./index.php" class="mb-0 me-5">
                    <select name="category" class="filter-categories border-0 mb-0" onchange="this.form.submit()">
                        <option value="">Shop by Category</option>
                        <option value="clothes">Clothes</option>
                        <option value="food">Food</option>
                        <option value="petsell">PET SELL</option>
                    </select>
                </form>
                <?php } ?>

                <?php if ($currentPage === 'index.php') { ?>
                <ul class="navbar-nav menu-list list-unstyled d-flex gap-md-3 mb-0">
                    <li class="nav-item"><a href="./index.php" class="nav-link active">Home</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Shop</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Blog</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Contact</a></li>
                    <li class="nav-item"><a href="#" class="nav-link">Others</a></li>
                </ul>
                <?php } ?>

                <?php if ($logged_in) { ?>
                <div class="d-none d-lg-flex align-items-end">
                    <ul class="d-flex justify-content-end list-unstyled m-0">
                        <li>
                            <a href="#" class="mx-3" data-bs-toggle="offcanvas" data-bs-target="#offcanvasCart"
                                aria-controls="offcanvasCart">
                                <iconify-icon icon="mdi:cart" class="fs-4 position-relative"></iconify-icon>
                                <span class="position-absolute translate-middle badge rounded-circle bg-primary pt-2">
                                    <?php echo $cart_count; ?>
                                </span>
                            </a>
                        </li>
                    </ul>
                </div>
                <?php } ?>
            </div>
        </div>
    </nav>
</div>
</header>

<!-- Cart Offcanvas -->
<div class="offcanvas offcanvas-end" tabindex="-1" id="offcanvasCart">
    <div class="offcanvas-header justify-content-center">
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <h4 class="d-flex justify-content-between align-items-center mb-3">
            <span class="text-primary">Your cart</span>
            <span class="badge bg-primary rounded-circle pt-2"><?php echo $cart_count; ?></span>
        </h4>
        <ul class="list-group mb-3">
            <?php
            if (!empty($cart_items)) {
                foreach ($cart_items as $item) {
                    ?>
            <li class="list-group-item d-flex justify-content-between lh-sm">
                <div>
                    <h6 class="my-0"><?php echo $item['uploader_name']; ?></h6>
                    <small class="text-body-secondary">Price: ₹<?php echo $item['price']; ?></small>
                </div>
                <span class="text-body-secondary">₹<?php echo $item['price']; ?></span>
            </li>
            <?php
                }
                ?>
            <li class="list-group-item d-flex justify-content-between">
                <span class="fw-bold">Total Rupee</span>
                <strong>₹<?php echo $total; ?></strong>
            </li>
            <?php
            } else {
            ?>
            <li class="list-group-item text-center">Your cart is empty.</li>
            <?php } ?>
        </ul>
        <a href="./user/cart.php" class="btn btn-primary w-100">Continue to checkout</a>
    </div>
</div>

<!-- Role Modal -->
<div class="modal fade" id="userRoleModal" tabindex="-1" aria-labelledby="userRoleModalLabel" aria-hidden="true">
    <div class="modal-dialog" style="max-width: 400px;">
        <div class="modal-content" style="border-radius: 15px; padding: 20px;">
            <div class="modal-header" style="border-bottom: none;">
                <h5 class="modal-title">Select Your Role</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"
                    style="background-color: #f0f0f0;"></button>
            </div>
            <div class="modal-body text-center">
                <p>Are you a Member or a User?</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="/waggy/member/register.php" class="btn btn-primary">Member</a>
                    <a href="/waggy/user/register.php" class="btn btn-success">User</a>
                </div>
            </div>
        </div>
    </div>
</div>