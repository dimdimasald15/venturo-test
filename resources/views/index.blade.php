<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        td,
        th {
            font-size: 11px;
        }
    </style>
    <title>TES - Venturo Camp Tahap 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
</head>

<body>
    <div class="card" style="margin: 2rem 1rem;">
        <div class="card-header">
            Venturo - Laporan penjualan tahunan per menu
        </div>
        <div class="card-body">
            <form action="" method="get">
                <div class="row">
                    <div class="col-2">
                        <div class="form-group">
                            <select id="my-select" class="form-control" name="tahun">
                                <option value="">Pilih Tahun</option>
                                <?php for ($i = 2021; $i < 2023; $i++) : ?>
                                    <option value="{{ $i }}" <?= $tahun == $i ? 'selected' : '' ?>>{{ $i }}</option>
                                <?php endfor; ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-4">
                        <button type="submit" class="btn btn-primary">
                            Tampilkan
                        </button>
                        @if($tahun)
                        <a href="http://tes-web.landa.id/intermediate/menu" target="_blank" rel="Array Menu" class="btn btn-secondary">
                            Json Menu
                        </a>
                        <a href="http://tes-web.landa.id/intermediate/transaksi?tahun=2021" target="_blank" rel="Array Transaksi" class="btn btn-secondary">
                            Json Transaksi
                        </a>
                        @endif
                    </div>
                </div>
            </form>
            <hr>
            @if($tahun)
            <div class="table-responsive">
                <table class="table table-hover table-bordered" style="margin: 0;">
                    <thead>
                        <tr class="table-dark">
                            <th rowspan="2" style="text-align:center;vertical-align: middle;width: 250px;">Menu</th>
                            <th colspan="12" style="text-align: center;">Periode Pada {{ $tahun }}
                            </th>
                            <th rowspan="2" style="text-align:center;vertical-align: middle;width:75px">Total</th>
                        </tr>
                        <tr class="table-dark">
                            <?php foreach ($bulan as $head) : ?>
                                <th style="text-align: center;width: 75px;"><?= $head ?></th>
                            <?php endforeach ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($menu as $key => $row) : ?>
                            <tr>
                                <td class="table-secondary" colspan="14"><b>{{ $key }}</b></td>
                            </tr>
                            @foreach($row as $m)
                            <tr>
                                <td>{{ $m->menu }}</td>
                                @foreach($harga as $key=>$h)
                                @if($key == $m->menu)
                                <?php
                                $subtotal = 0;
                                if (isset($h) && is_array($h) && !empty($h)) :
                                    foreach ($h as $key => $row2) :
                                        $subtotal += $row2;
                                ?>
                                        <td style="text-align: right;">
                                            @if($row2)
                                            {{ format_uang($row2) }}
                                            @endif
                                        </td>
                                <?php endforeach;
                                endif; ?>
                                @endif
                                @endforeach
                                <td style="text-align: right;"><b>{{ format_uang($subtotal) }}</b></td>
                            </tr>
                            @endforeach
                        <?php endforeach ?>
                        <tr class="table-dark">
                            <td><b>Total</b></td>
                            <?php
                            $totalVertikal = 0;
                            foreach ($totals as $t) :
                                $totalVertikal += $t;
                            ?>
                                <td style="text-align: right;">
                                    @if($t)
                                    <b>{{ format_uang($t) }}</b>
                                    @endif
                                </td>
                            <?php endforeach; ?>
                            <td style="text-align: right;"><b>
                                {{ format_uang($totalVertikal) }}
                            </b></td>
                        </tr>
                    </tbody>
                </table>
            </div>
            @endif
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>

</html>