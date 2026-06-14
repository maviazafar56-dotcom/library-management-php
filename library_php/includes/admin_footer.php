</div><!-- end .content -->
<script>
function toggleSub(id) {
    var el = document.getElementById(id);
    if (el) el.classList.toggle('open');
}
$(document).ready(function() {
    if ($('#dataTable').length) {
        $('#dataTable').DataTable({ pageLength: 10 });
    }
});
// Notification count polling
function loadNotifyCount() {
    setInterval(function() {
        var xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function() {
            if (this.readyState == 4 && this.status == 200) {
                var el = document.getElementById('notify_number');
                if (el) el.innerHTML = this.responseText;
            }
        };
        xhr.open('GET', '../admin/notify_count.php', true);
        xhr.send();
    }, 3000);
}
loadNotifyCount();
</script>
</body>
</html>
