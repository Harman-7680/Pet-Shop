<section id="register" style="background: url('images/background-img.png') no-repeat;">
    <div class="container ">
        <div class="row my-5 py-5">
            <div class="offset-md-3 col-md-6 my-5 ">
                <h2 class="display-3 fw-normal text-center">Get 20% Off on <span class="text-primary">first
                        Purchase</span>
                </h2>
                <form id="registerForm" action="./user/login.php" method="post" onsubmit="return check()">
                    <div class="mb-3">
                        <input type="email" class="form-control form-control-lg" name="email" id="email"
                            placeholder="Enter Your Email Address">
                    </div>
                    <div class="mb-3">
                        <input type="password" class="form-control form-control-lg" name="password" id="password"
                            placeholder="Enter Your Password">
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-dark btn-lg rounded-1" name="submit">Login now</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>