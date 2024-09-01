<div id="btn-to-top" class="buy-now">
    <a href="#" class="btn btn-primary btn-buy-now">
        <i class="bx bx-up-arrow-alt"></i>
    </a>
</div>

<script>
    const btnToTop = document.getElementById('btn-to-top');

    window.onscroll = function() {
        if (window.pageYOffset === 0) {
            btnToTop.style.display = 'none';
        } else {
            btnToTop.style.display = 'block';
        }
    };
</script>
