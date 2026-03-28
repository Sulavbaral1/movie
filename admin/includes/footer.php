</div><!-- end admin-content -->
</div><!-- end admin-main -->
</div><!-- end admin-layout -->

<script>
    // Confirm delete helper
    function confirmDelete(message, callback) {
        if (confirm(message || 'Are you sure? This cannot be undone.')) callback();
    }

    // AJAX helper
    function adminAjax(url, data, callback) {
        const body = Object.keys(data).map(k => `${encodeURIComponent(k)}=${encodeURIComponent(data[k])}`).join('&');
        fetch(url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body
        })
            .then(r => r.json())
            .then(callback)
            .catch(err => console.error('Admin AJAX error:', err));
    }
</script>
</body>

</html>