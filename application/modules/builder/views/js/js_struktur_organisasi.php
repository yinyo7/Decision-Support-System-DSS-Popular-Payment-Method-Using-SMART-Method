<script>
    function getEselon1(parent, elementE1, elementE2, recent, callback) {
        var status_code = $(parent).val();

        $(elementE1).html("<option>--Eselon 1--</option>");
        $(elementE2).html("<option>--Eselon 2--</option>");

        $.ajax({
            url: "<?= site_url('builder/getdata/getEselon1') ?>",
            method: "POST",
            data: {
                status_code: status_code,
                recent: recent,
            },
            beforeSend: function(b) {
        $(elementE1).html("<option>Memuat...</option>");
            },
            success: function(r) {
                $(elementE1).html(r);

                if (callback != null) {
                    callback();
                }
            }
        });
    }

    function getEselon2(parent, elementE2, recent) {
        var eselon1_code = $(parent).val();

        $(elementE2).html("<option>--Eselon 2--</option>");

        $.ajax({
            url: "<?= site_url('builder/getdata/getEselon2') ?>",
            method: "POST",
            data: {
                eselon1_code: eselon1_code,
                recent: recent,
            },
            beforeSend: function(b) {
                $(elementE2).html("<option>Memuat...</option>");
            },
            success: function(r) {
                $(elementE2).html(r);
            }
        });
    }
</script>