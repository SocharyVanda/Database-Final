@if (session('success') || session('status'))
    <div class="wp-toast-wrap" id="wpFlashToast">
        <div class="wp-toast">
            <div class="wp-toast-icon"><i class="bi bi-check-circle-fill"></i></div>
            <div class="wp-toast-text">{{ session('success') ?? session('status') }}</div>
            <button type="button" class="wp-toast-close" onclick="document.getElementById('wpFlashToast').remove()">
                <i class="bi bi-x"></i>
            </button>
        </div>
    </div>
    <script>
        setTimeout(function () {
            var el = document.getElementById('wpFlashToast');
            if (el) {
                el.style.opacity = '0';
                setTimeout(function () { el.remove(); }, 400);
            }
        }, 5000);
    </script>
@endif
