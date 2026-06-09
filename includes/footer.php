<!-- END PAGE CONTENT -->
</div>

<!-- FOOTER -->
<div class="footer">
    <p>Online Clearance System © <?php echo date("Y"); ?></p>
    <small>All Rights Reserved | Developed for Student Clearance Management</small>
</div>

<div id="loader">
    <div class="spinner"></div>
</div>

<!-- END MAIN CONTENT -->
</div>

<!-- END LAYOUT -->
</div>

<!-- GLOBAL MODAL -->
<div id="globalModal" style="
    display:none;
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    background:rgba(0,0,0,0.7);
    justify-content:center;
    align-items:center;
    z-index:9999;
">
    <div style="background:#fff; padding:20px; border-radius:10px;">
        <img id="modalImage" style="max-width:500px;">
        <br><br>
        <button onclick="closeModal()" class="btn">Close</button>
    </div>
</div>

<!-- SCRIPTS MUST BE OUTSIDE MODAL -->
<script src="../assets/js/main.js"></script>
<script src="../assets/js/script.js"></script>

</body>
</html>