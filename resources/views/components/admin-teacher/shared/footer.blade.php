<footer id="footer" class="footer">
    <div class="copyright">
        {{ 2024 }} &copy; <strong>
            <span onclick="window.location.href = '/{{ Auth::user()->role }}'" class="cursor-pointer">
                MonitorEduSystem
            </span>
        </strong>
    </div>
    <div class="credits">
        All Rights Reserved
    </div>
</footer>
