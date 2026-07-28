<footer class="wp-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-4">
                <h3 class="font-serif mb-3">WedPod</h3>
                <p class="opacity-75 small" style="max-width: 280px;">
                    Elevating the art of wedding planning through timeless design and unparalleled service.
                </p>
                <div class="mt-3">
                    <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-icon"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Company</h6>
                <a href="#">About Us</a>
                <a href="#">Concierge</a>
                <a href="#">Sustainability</a>
                <a href="#">Press</a>
            </div>

            <div class="col-6 col-lg-2">
                <h6>Experience</h6>
                <a href="#">Venues</a>
                <a href="#">Planners</a>
                <a href="#">Gallery</a>
                <a href="#">Stories</a>
            </div>

            <div class="col-lg-4">
                <h6>Inspiration</h6>
                <p class="small opacity-75">Receive curated wedding inspiration and exclusive venue releases.</p>
                <form class="d-flex gap-2" action="#" method="POST">
                    @csrf
                    <input type="email" name="email" class="form-control form-control-sm" placeholder="Email Address" required>
                    <button type="submit" class="btn btn-wp-primary btn-sm">Join</button>
                </form>
            </div>
        </div>

        <div class="wp-footer-bottom d-flex flex-column flex-md-row justify-content-between">
            <span>&copy; {{ date('Y') }} WedPod Inc. All rights reserved.</span>
            <span>
                <a href="#" class="d-inline">Privacy Policy</a> &nbsp;·&nbsp;
                <a href="#" class="d-inline">Terms of Service</a>
            </span>
        </div>
    </div>
</footer>
