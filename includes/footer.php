        </div>
        <footer class="footer">BizTrack · Business Expense Tracking System <span>Built with PHP & MySQL</span></footer>
    </main>
</div>
<script>
document.querySelectorAll('[data-confirm]').forEach(el => el.addEventListener('click', e => {
    if (!confirm(el.getAttribute('data-confirm'))) e.preventDefault();
}));
</script>
</body>
</html>
