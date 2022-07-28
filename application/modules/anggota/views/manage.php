<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0"><?= $title; ?></h1>
                </div><!-- /.col -->
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="breadcrumb-item"><a href="#">Home</a></li>
                        <li class="breadcrumb-item"><a href="#">Transaksi</a></li>
                        <li class="breadcrumb-item"><a href="<?= site_url($module); ?>"><?= $title; ?></a></li>
                        <li class="breadcrumb-item active"><?= $title_form; ?></li>
                    </ol>
                </div><!-- /.col -->
            </div><!-- /.row -->
        </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-header">
                            <h3 class="card-title"><?= $title_form; ?></h3>
                        </div>
                        <!-- /.card-header -->
                        <div class="card-body">

                            <form action="<?= site_url($module); ?>process" class="form-horizontal" id="form-anggota" method="POST">
                                <input type="hidden" id="type" name="type" value="<?= $type; ?>">
                                <input type="hidden" name="id" value="<?= (isset($row) ? $row->id : ""); ?>">

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">No. Anggota</label>
<<<<<<< HEAD
                                    <div class="col-sm-3">
                                        <input type="text" name="no_anggota" class="form-control" id="no_anggota" placeholder="No. Anggota" value="<?= (isset($row) ? $row->no_anggota : ""); ?>">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">NIP</label>
                                    <div class="col-sm-4">
                                        <input type="text" name="nip" class="form-control" id="nip" placeholder="NIP" value="<?= (isset($row) ? $row->nip : ""); ?>">
=======
                                    <div class="col-sm-4">
                                        <input type="text" name="no_anggota" class="form-control" id="no_anggota" placeholder="No. Anggota" value="<?= (isset($row) ? $row->no_anggota : ""); ?>">
>>>>>>> 43aa121fb11a98faa67265cd0b3c33eb76d4f5d1
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Nama Lengkap</label>
                                    <div class="col-sm-4">
                                        <input type="text" name="nama" class="form-control" id="nama" placeholder="Nama Lengkap" value="<?= (isset($row) ? $row->nama : ""); ?>">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Tempat Tanggal Lahir</label>
                                    <div class="col-sm-2">
                                        <input type="text" name="tempat_lahir" class="form-control" id="tempat_lahir" placeholder="Tempat Lahir" value="<?= (isset($row) ? $row->tempat_lahir : ""); ?>">
                                    </div>
                                    <div class="col-sm-2">
                                        <div class="input-group date" id="tanggal_lahir" data-target-input="nearest">
                                            <input type="text" name="tanggal_lahir" class="form-control datetimepicker-input" data-target="#tanggal_lahir" value="<?= (isset($row) ? date("d-m-Y", strtotime($row->tanggal_lahir)) : ""); ?>">
                                            <div class="input-group-append" data-target="#tanggal_lahir" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
<<<<<<< HEAD
=======
                                    <label for="" class="col-sm-2 col-form-label">Jenis Kelamin</label>
                                    <div class="col-sm-4">
                                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-control select2 select2-success" data-dropdown-css-class="select2-success">
                                            <option value="">--Jenis Kelamin--</option>
                                            <option value="Laki-laki" <?= (isset($row) ? $row->jenis_kelamin == "Laki-laki" ? "selected" : "" : ""); ?>>Laki-laki</option>
                                            <option value="Perempuan" <?= (isset($row) ? $row->jenis_kelamin == "Perempuan" ? "selected" : "" : ""); ?>>Perempuan</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">NIP</label>
                                    <div class="col-sm-4">
                                        <input type="text" name="nip" class="form-control" id="nip" placeholder="NIP" value="<?= (isset($row) ? $row->nip : ""); ?>">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">No. NPWP</label>
                                    <div class="col-sm-4">
                                        <input type="text" name="no_npwp" class="form-control" id="no_npwp" placeholder="No. NPWP" value="<?= (isset($row) ? $row->no_npwp : ""); ?>">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Alamat KTP</label>
                                    <div class="col-sm-4">
                                        <input type="text" name="alamat_ktp" class="form-control" id="alamat_ktp" placeholder="Alamat KTP" value="<?= (isset($row) ? $row->alamat_ktp : ""); ?>">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Alamat Domisili</label>
                                    <div class="col-sm-4">
                                        <input type="text" name="alamat_domisili" class="form-control" id="alamat_domisili" placeholder="Alamat Domisili" value="<?= (isset($row) ? $row->alamat_domisili : ""); ?>">
                                    </div>
                                </div>

                                <div class="form-group row">
>>>>>>> 43aa121fb11a98faa67265cd0b3c33eb76d4f5d1
                                    <label for="" class="col-sm-2 col-form-label">Status Pegawai</label>
                                    <div class="col-sm-4">
                                        <select name="status_pegawai" id="status_pegawai" class="form-control select2 select2-success" data-dropdown-css-class="select2-success" onchange="getEselon1('#status_pegawai', '#eselon1', '#eselon2', '');">
                                            <option value="">--Status Pegawai--</option>
                                            <?php
                                            foreach ($status_pegawai as $sp) {
                                                $s = "";
                                                if (isset($row)) {
                                                    if ($row->status_pegawai == $sp->code) {
                                                        $s = "selected";
                                                    }
                                                }
                                            ?>
                                                <option value="<?= $sp->code; ?>" <?= $s; ?>><?= $sp->status_name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Eselon 1</label>
                                    <div class="col-sm-4">
                                        <select name="eselon1" id="eselon1" class="form-control select2 select2-success" data-dropdown-css-class="select2-success" onchange="getEselon2('#eselon1', '#eselon2');">
                                            <option value="">--Eselon 1--</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Eselon 2</label>
                                    <div class="col-sm-4">
                                        <select name="eselon2" id="eselon2" class="form-control select2 select2-success" data-dropdown-css-class="select2-success">
                                            <option value="">--Eselon 2--</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Jabatan</label>
                                    <div class="col-sm-4">
                                        <select name="jabatan" id="jabatan" class="form-control select2 select2-success" data-dropdown-css-class="select2-success">
                                            <option value="">--Jabatan--</option>
                                            <?php
                                            foreach ($jabatan as $jab) {
                                                $s = "";
                                                if (isset($row)) {
                                                    if ($row->jabatan == $jab->code) {
                                                        $s = "selected";
                                                    }
                                                }
                                            ?>
                                                <option value="<?= $jab->code; ?>" <?= $s; ?>><?= $jab->name; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Golongan</label>
                                    <div class="col-sm-4">
                                        <select name="golongan" id="golongan" class="form-control select2 select2-success" data-dropdown-css-class="select2-success">
                                            <option value="">--Golongan--</option>
                                            <?php
                                            foreach ($golongan as $gol) {
                                                $s = "";
                                                if (isset($row)) {
                                                    if ($row->golongan == $gol->id) {
                                                        $s = "selected";
                                                    }
                                                }
                                            ?>
                                                <option value="<?= $gol->id; ?>" <?= $s; ?>><?= $gol->golongan; ?></option>
                                            <?php } ?>
                                        </select>
                                    </div>
                                </div>

<<<<<<< HEAD
=======
                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Gaji</label>
                                    <div class="col-sm-4">
                                        <input type="text" name="gaji" class="form-control" id="gaji" placeholder="Gaji" value="<?= (isset($row) ? $row->gaji : ""); ?>">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">No. Telp</label>
                                    <div class="col-sm-4">
                                        <input type="text" name="no_telp" class="form-control" id="no_telp" placeholder="No Telp" value="<?= (isset($row) ? $row->no_telp : ""); ?>">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">TMT Masuk</label>
                                    <div class="col-sm-2">
                                        <div class="input-group date" id="tmt_masuk" data-target-input="nearest">
                                            <input type="text" name="tmt_masuk" class="form-control datetimepicker-input" data-target="#tmt_masuk" value="<?= (isset($row) ? date("d-m-Y", strtotime($row->tmt_masuk)) : ""); ?>">
                                            <div class="input-group-append" data-target="#tmt_masuk" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">TMT Keluar</label>
                                    <div class="col-sm-2">
                                        <div class="input-group date" id="tmt_keluar" data-target-input="nearest">
                                            <input type="text" name="tmt_keluar" class="form-control datetimepicker-input" data-target="#tmt_keluar" value="<?= (isset($row) ? date("d-m-Y", strtotime($row->tmt_keluar)) : ""); ?>">
                                            <div class="input-group-append" data-target="#tmt_keluar" data-toggle="datetimepicker">
                                                <div class="input-group-text"><i class="fa fa-calendar"></i></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">No. Rekening</label>
                                    <div class="col-sm-4">
                                        <input type="text" name="no_rekening" class="form-control" id="no_rekening" placeholder="No Rekening" value="<?= (isset($row) ? $row->no_rekening : ""); ?>">
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="" class="col-sm-2 col-form-label">Kondisi Keanggotaan</label>
                                    <div class="col-sm-4">
                                        <select name="kondisi_keanggotaan" id="kondisi_keanggotaan" class="form-control select2 select2-success" data-dropdown-css-class="select2-success">
                                            <option value="">--Kondisi Keanggotaan--</option>
                                            <option value="Aktif" <?= (isset($row) ? $row->kondisi_keanggotaan == "Aktif" ? "selected" : "" : ""); ?>>Aktif</option>
                                            <option value="Pasif" <?= (isset($row) ? $row->kondisi_keanggotaan == "Pasif" ? "selected" : "" : ""); ?>>Pasif</option>
                                            <option value="Keluar" <?= (isset($row) ? $row->kondisi_keanggotaan == "Keluar" ? "selected" : "" : ""); ?>>Keluar</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <label for="">Pilih Photo</label>
                                    <input type="file" name="photo" id="photo" accept="image/png, image/jpeg, image/jpg, image/gif" value="<?= (isset($row) ? $row->photo : ""); ?>">
                                </div>

>>>>>>> 43aa121fb11a98faa67265cd0b3c33eb76d4f5d1
                            </form>

                        </div>

                        <div class="card-footer">
                            <div class="text-right">
                                <a href="<?= site_url($module); ?>" class="btn btn-sm btn-warning">Kembali</a>
                                <button class="btn btn-sm btn-success" type="button" id="btn_save" onclick="saveAnggota();">Simpan</button>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </div>

</div>


<?php $this->load->view('builder/js/js_struktur_organisasi') ?>

<script>
    $(function() {
        $('.select2').select2();

        $('#tanggal_lahir').datetimepicker({
            format: 'DD-MM-YYYY'
        });
<<<<<<< HEAD
=======

        $('#tmt_masuk').datetimepicker({
            format: 'DD-MM-YYYY'
        });

        $('#tmt_keluar').datetimepicker({
            format: 'DD-MM-YYYY'
        });
>>>>>>> 43aa121fb11a98faa67265cd0b3c33eb76d4f5d1
    });

    <?php if ($type == "edit") { ?>
        getEselon1('#status_pegawai', '#eselon1', '#eselon2', '<?= $row->eselon1; ?>', function() {
            getEselon2('#eselon1', '#eselon2', '<?= $row->eselon2; ?>');
        });
    <?php } ?>

    function saveAnggota() {
        $("#form-anggota").submit();
    }
</script>