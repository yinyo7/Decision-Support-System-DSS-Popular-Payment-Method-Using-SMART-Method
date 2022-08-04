<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-success elevation-4">
    <!-- Brand Logo -->
    <a href="#" class="brand-link">
        <img src="<?= base_url(); ?>assets/dist/img/koperasi_logo.png" alt="Kopkarhutan Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <span class="brand-text font-weight-light">KOPKARHUTAN</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= base_url('assets/img/') . $this->session->userdata('image'); ?>" class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block"><?= $this->session->userdata('name'); ?></a>
            </div>
        </div>

        <!-- SidebarSearch Form -->
        <!-- <div class="form-inline">
            <div class="input-group" data-widget="sidebar-search">
                <input class="form-control form-control-sidebar bg-white" type="search" placeholder="Search" aria-label="Search">
                <div class="input-group-append">
                    <button class="btn btn-sidebar bg-dark-secondary ">
                        <i class="fas fa-search fa-fw"></i>
                    </button>
                </div>
            </div>
        </div> -->

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-flat nav-child-indent" data-widget="treeview" role="menu" data-accordion="false">
                <!-- Add icons to the links using the .nav-icon class
               with font-awesome or any other icon font library -->
                <li class="nav-item">
                    <a href="<?= base_url('dashboard'); ?>" class="nav-link" <?= am('anggota') ?>>
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>
                            Dashboard
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= base_url('anggota'); ?>" class="nav-link <?= am('anggota') ?>">
                        <i class="nav-icon fas fa-user-friends"></i>
                        <p>
                            Anggota
                        </p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-asterisk"></i>
                        <p>
                            Transaksi
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= site_url('transaksi/simpanan'); ?>" class="nav-link <?= am('simpanan'); ?>">
                                <i class="fas fa-briefcase nav-icon"></i>
                                <p>Simpanan</p>
                            </a>
                        </li>

                        <li class="nav-item">
                            <a href="<?= site_url('transaksi/pinjaman'); ?>" class="nav-link <?= am('pinjaman'); ?>">
                                <i class="fas fa-hand-holding-medical nav-icon"></i>
                                <p>Pinjaman</p>
                            </a>
                        </li>

                    </ul>
                </li> <!-- Transaksi -->

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-stream"></i>
                        <p>
                            Master Data
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="<?= site_url('master_data/daftar_perkiraan'); ?>" class="nav-link <?= am('daftar_perkiraan'); ?>">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Daftar Perkiraan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= site_url('master_data/status_pegawai'); ?>" class="nav-link <?= am('status_pegawai'); ?>">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Status Pegawai</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= site_url('master_data/eselon1'); ?>" class="nav-link <?= am('eselon1'); ?>">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Eselon 1</p>
                            </a>
                        </li>
                        <!-- <li class="nav-item">
                            <a href="<?= site_url('master_data/eselon2'); ?>" class="nav-link <?= am('eselon2'); ?>">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Eselon 2</p>
                            </a>
                        </li> -->
                        <li class="nav-item">
                            <a href="<?= site_url('master_data/jabatan'); ?>" class="nav-link <?= am('jabatan'); ?>">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Jabatan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= site_url('master_data/golongan'); ?>" class="nav-link <?= am('golongan'); ?>">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Golongan</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="<?= site_url('master_data/transaction_type'); ?>" class="nav-link <?= am('transaction_type'); ?>">
                                <i class="fas fa-caret-right nav-icon"></i>
                                <p>Jenis Transaksi</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="<?= site_url('pengguna/pengguna'); ?>" class="nav-link <?= am('pengguna'); ?>">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Pengguna</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="javascript:;" class="nav-link" onclick="logout();">
                        <i class="nav-icon fas fa-sign-out-alt"></i>
                        <p>Sign-out</p>
                    </a>
                </li>
            </ul>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>

<script>
    // function logout() {
    //     confirm("Anda yakin mau keluar?");
    // }

    function login() {}

    function logout() {
        Swal.fire({
            title: 'Anda yakin mau keluar?',
            showCancelButton: true,
            confirmButtonText: 'Keluar',
            confirmButtonColor: '#cc2f2f',
            denyButtonText: `Cancel`,
        }).then((result) => {
            /* Read more about isConfirmed, isDenied below */
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?php echo site_url('login/logout'); ?>',
                    method: 'post',
                    success: function(data) {
                        location.reload();
                    }
                });
                Swal.fire('Berhasil keluar', '', 'success')
            } else if (result.isDenied) {
                Swal.fire('Changes are not saved', '', 'info')
            }
        })
    }
</script>