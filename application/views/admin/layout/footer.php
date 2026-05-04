</div> <footer class="bg-white text-center py-3 mt-auto border-top">
            <small class="text-muted">&copy; <?= date('Y') ?> SF Coffee Admin System. Made with <i class="fas fa-heart text-danger"></i></small>
        </footer>

    </div> </div> <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Script untuk Toggle Sidebar (Buka/Tutup)
    document.addEventListener("DOMContentLoaded", function(event) {
        const sidebarToggle = document.getElementById('sidebarCollapse');
        const sidebar = document.getElementById('sidebar');
        const content = document.getElementById('content');

        if(sidebarToggle){
            sidebarToggle.addEventListener('click', function (){
                sidebar.classList.toggle('active');
                content.classList.toggle('active');
            });
        }
    });
</script>
</body>
</html>