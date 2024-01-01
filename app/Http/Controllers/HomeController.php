<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $tahun = $request->input('tahun');
        $data = [
            "tahun" => $tahun,
        ];

        if ($tahun !== NULL) {
            $client = new \GuzzleHttp\Client();
            $url1 = "http://tes-web.landa.id/intermediate/menu";
            $res1 = $client->get($url1);
            $content1 = (string) $res1->getBody();

            $url2 = "http://tes-web.landa.id/intermediate/transaksi?tahun=" . $tahun;
            // $url2 = "http://tes-web.landa.id/intermediate/transaksi?tahun=2021";
            $res2 = $client->get($url2);
            $content2 = (string) $res2->getBody();

            $menu = $this->getContent($content1);
            $harga = $this->getContent($content2);

            $listMenu = [];
            foreach (json_decode($content1) as $row) {
                $listMenu[] = $row->menu;
            }
            
            $resultHarga = $this->totalPerbulan($listMenu, $harga);

            $totals = [];
            foreach ($resultHarga as $data) {
                foreach ($data as $bulan => $jumlah) {
                    if (!isset($totals[$bulan])) {
                        $totals[$bulan] = 0;
                    }

                    $totals[$bulan] += $jumlah;
                }
            }

            $bulan = [
                'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agt', 'Sept', 'Okt', 'Nov', 'Des'
            ];

            $data = [
                "menu" => $menu,
                "harga" => $resultHarga,
                "bulan" => $bulan,
                "totals" => $totals,
                "tahun" => $tahun,
            ];
        }

        return view('index', $data);
    }

    public function getContent($content)
    {
        $arr = [];
        foreach (json_decode($content) as $item) {
            $kategori = isset($item->kategori) ? ucwords($item->kategori) : $item->menu;
            // Jika kategori belum ada, inisialisasikan sebagai array kosong
            if (!isset($arr[$kategori])) {
                $arr[$kategori] = [];
            }
            // Tambahkan objek ke array kategori
            $arr[$kategori][] = $item;
        }

        return $arr;
    }

    public function totalPerbulan($listMenu, $harga)
    {
        foreach ($listMenu as $row) {
            if (isset($harga[$row]) && is_array($harga[$row]) && !empty($harga[$row])) {
                foreach ($harga[$row] as $item) {
                    $bulan = intval(date('m', strtotime($item->tanggal)));
                    // Jika belum ada, inisialisasikan sebagai array kosong
                    if (!isset($totalPerBulan[$item->menu][$bulan])) {
                        $totalPerBulan[$item->menu][$bulan] = 0;
                    }
                    // Tambahkan total pembelian ke array berdasarkan bulan
                    $totalPerBulan[$item->menu][$bulan] += $item->total;
                }
            } else {
                $totalPerBulan[$row] = array_fill(1, 12, 0);
            }
        }
        
        foreach ($totalPerBulan as $k => $h) :
            $resultArray = array_fill(1, 12, 0);
            $resultHarga[$k] = array_replace($resultArray, $h);
        endforeach;

        return $resultHarga;
    }
}
