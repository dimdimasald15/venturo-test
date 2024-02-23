<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CTransaction extends Controller
{
    private function getUrl($url)
    {
        $client = new \GuzzleHttp\Client();
        $res = $client->get($url);
        $content = (string) $res->getBody();
        return $content;
    }

    public function index(Request $request)
    {
        $tahun = $request->input('tahun');
        $data = [
            "tahun" => $tahun,
        ];

        if ($tahun !== NULL) {
            $url1 = "http://tes-web.landa.id/intermediate/menu";
            $url2 = "http://tes-web.landa.id/intermediate/transaksi?tahun=" . $tahun;
            $content1 = $this->getUrl($url1);
            $content2 = $this->getUrl($url2);

            $menus = $this->getContent($content1);
            $transactions = $this->getContent($content2);

            // Mengambil nilai menu dari setiap objek dalam koleksi
            $listMenu = collect(json_decode($content1))->pluck('menu')->toArray();

            $resultTransactions = $this->totalPerMonth($listMenu, $transactions);

            $totals = [];
            foreach ($resultTransactions as $data) {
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
                "menu" => $menus,
                "transaksi" => $resultTransactions,
                "bulan" => $bulan,
                "totals" => $totals,
                "tahun" => $tahun,
                "title" => "CTransaction"
            ];
        }

        return view('index', $data);
    }

    private function getContent($content)
    {
        // Decode JSON dan konversi menjadi koleksi
        $items = collect(json_decode($content));
        // Kelompokkan berdasarkan kategori atau menu jika kategori tidak tersedia
        $grouped = $items->groupBy(function ($item) {
            return isset($item->kategori) ? ucwords($item->kategori) : $item->menu;
        });
        return $grouped->toArray();
    }

    private function totalPerMonth($listMenu, $trx)
    {
        foreach ($listMenu as $row) {
            // Filter transaksi yang sesuai dengan menu
            $filteredTrx = collect($trx[$row] ?? [])->filter(function ($item) {
                return isset($item->tanggal) && isset($item->total);
            });
            // Hitung total per bulan untuk setiap menu
            $totalPerMonth[$row] = $filteredTrx->groupBy(function ($item) {
                return intval(date('m', strtotime($item->tanggal)));
            })->map(function ($group) {
                return $group->sum('total');
            })->toArray();
        }
        $resultArray = array_fill(1, 12, 0);
        $resultTrx = collect($totalPerMonth)->map(function ($totals) use ($resultArray) {
            return array_replace($resultArray, $totals);
        })->toArray();
        return $resultTrx;
    }
}
