<!-- Control Sidebar -->
<aside class="control-sidebar control-sidebar-dark">
	<!-- Control sidebar content goes here -->
	<div class="p-3">
		<h5>Title</h5>
		<p>Sidebar content</p>
	</div>
</aside>
<!-- /.control-sidebar -->

<!-- Main Footer -->
<footer class="main-footer">
	<!-- Default to the left -->
	<strong>© 2023 GoPay - PT Dompet Anak Bangsa.</strong> All Rights Reserved.
</footer>
</div>
<!-- ./wrapper -->

<!-- For active menu -->
<script type="text/javascript">
	var r = $("a.nav-link.active").parent().parent().parent();
	r.addClass("menu-open");
	r.children().addClass("active");

	// Notification Info
	<?php if ($this->session->flashdata('info_type')) { ?>
		Toast.fire({
			icon: '<?= $this->session->flashdata('info_type'); ?>',
			title: '<?= $this->session->flashdata('info_title'); ?>',
		})
	<?php } ?>
</script>
</body>

</html>