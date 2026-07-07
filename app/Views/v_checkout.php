<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

        <?= form_hidden('username', session()->get('username')) ?>

        <?= form_input([
            'type' => 'hidden', 
            'name' => 'total_harga', 
            'id' => 'total_harga']) ?>

        <div class="col-12">
            <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'nama',
                'id'       => 'nama',
                'class'    => 'form-control',
                'value'    => session()->get('username'),
                'readonly' => true]) ?>
        </div>

        <div class="col-12">
            <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'  => 'alamat',
                'id'    => 'alamat',
                'class' => 'form-control']) ?>
        </div> 

        <div class="col-12"> 
            <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
            <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
        </div>
        
        <div class="col-12"> 
            <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?> 
            <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
        </div>

        <div class="col-12">
            <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'ongkir',
                'id'       => 'ongkir',
                'class'    => 'form-control',
                'readonly' => true]) ?>
        </div>

        <!-- FIELD INPUT KODE KUPON BARU -->
        <div class="col-12">
            <?= form_label('Kode Kupon', 'kupon_code', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'        => 'kupon_code',
                'id'          => 'kupon_code',
                'class'       => 'form-control',
                'placeholder' => 'Masukkan kode kupon jika ada']) ?>
            <small class="text-muted">Tersedia: HEMAT20, HEMAT30, MEMBER25</small>
        </div>

        <div class="col-12 mt-3">
            <?= form_submit(
                'submit',
                'Buat Pesanan',
                ['class' => 'btn btn-primary w-100']) ?>
        </div>

        <?= form_close() ?> 
    </div>

    <div class="col-lg-6">
        <h5>Ringkasan Pesanan</h5>
        <table class="table">
        <thead>
            <tr>
                <th scope="col">Nama</th>
                <th scope="col">Harga</th>
                <th scope="col">Jumlah</th>
                <th scope="col">Sub Total</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            if (!empty($items)) :
                foreach ($items as $index => $item) :
            ?>
                    <tr>
                        <td><?= esc($item['name']) ?></td>
                        <td><?= number_to_currency($item['price'], 'IDR') ?></td>
                        <td><?= $item['qty'] ?></td>
                        <td><?= number_to_currency($item['price'] * $item['qty'], 'IDR') ?></td>
                    </tr>
            <?php
                endforeach;
            endif;
            ?>
            <tr class="border-top">
                <td colspan="2"></td>
                <td>Subtotal</td>
                <td><?= number_to_currency($total, 'IDR') ?></td>
            </tr>

            <tr>
                <td colspan="2"></td>
                <td style="color:red">Diskon Kupon</td>
                <td style="color:red">- <span id="diskon_view">IDR 0</span></td>
            </tr>

            <tr>
                <td colspan="2"></td>
                <td>PPN (12%)</td>
                <td><span id="ppn_view">IDR 0</span></td>
            </tr>

            <tr>
                <td colspan="2"></td>
                <td>Biaya Admin</td>
                <td><span id="admin_view">IDR 0</span></td>
            </tr>

            <tr>
                <td colspan="2"></td>
                <td>Ongkir</td>
                <td><span id="ongkir_view">IDR 0</span></td>
            </tr>

            <tr class="table-light">
                <td colspan="2"></td>
                <td><b>Grand Total</b></td>
                <td><b><span id="total_view"><?= number_to_currency($total, 'IDR') ?></span></b></td>
            </tr>
        </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    let ongkir = 0;
    let subtotal = <?= $total ?>;
    
    hitungTotal();

    // Trigger hitung ulang real-time setiap kali user mengetik kode kupon
    $("#kupon_code").on('input', function() {
        hitungTotal();
    });

    function hitungTotal() {
        // 1. Perhitungan Diskon Kupon
        let kupon = $("#kupon_code").val().toUpperCase().trim();
        let persenDiskon = 0;
        if (kupon === 'HEMAT20') persenDiskon = 0.20;
        if (kupon === 'HEMAT30') persenDiskon = 0.30;
        if (kupon === 'MEMBER25') persenDiskon = 0.25;
        let diskonKupon = subtotal * persenDiskon;

        // 2. Perhitungan PPN 12%
        let ppn = subtotal * 0.12;

        // 3. Perhitungan Biaya Admin Berjenjang
        let biayaAdmin = 0;
        if (subtotal <= 15000000) {
            biayaAdmin = subtotal * 0.005;
        } else if (subtotal > 15000000 && subtotal <= 35000000) {
            biayaAdmin = subtotal * 0.007;
        } else {
            biayaAdmin = subtotal * 0.009;
        }

        // 4. Penghitungan Akhir Grand Total
        let grandTotal = (subtotal - diskonKupon + ppn + biayaAdmin) + ongkir;

        // Inject Hasil ke DOM komponen UI HTML
        $("#ongkir").val(ongkir);
        $("#ongkir_view").text(`IDR ${ongkir.toLocaleString('id-ID')}`);
        $("#diskon_view").text(`IDR ${diskonKupon.toLocaleString('id-ID')}`);
        $("#ppn_view").text(`IDR ${ppn.toLocaleString('id-ID')}`);
        $("#admin_view").text(`IDR ${biayaAdmin.toLocaleString('id-ID')}`);
        $("#total_view").text(`IDR ${grandTotal.toLocaleString('id-ID')}`);
        $("#total_harga").val(grandTotal);
    }

    $('#kelurahan').select2({
        placeholder: 'Cari daerah tujuan',
        minimumInputLength: 3,
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return {
                    q: params.term
                };
            },
            processResults: function(data) {
                return data;
            },
            cache: true
        } 
    });

    $("#kelurahan").on('change', function () {
        let id_kelurahan = $(this).val();

        $("#layanan").empty();
        ongkir = 0;
        hitungTotal(); 

        $.ajax({
            url: "<?= site_url('ajax/costs') ?>", 
            dataType: "json",
            data: {
                destination: id_kelurahan
            },
            success: function (data) { 
                $("#layanan").append('<option value="0">-- Pilih Layanan Pengiriman --</option>');
                
                data.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });
            }
        });
    });

    $("#layanan").on('change', function() {
        ongkir = parseInt($(this).val()) || 0;
        hitungTotal();
    }); 
});
</script>
<?= $this->endSection() ?>