<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use App\Exports\SalesExport;
use Maatwebsite\Excel\Excel as ExcelWriter;

class AdminReportController extends Controller
{
    public function sales(Request $request)
    {
        $range = $request->query('range', '7'); // 7 atau 30
        $days = in_array($range, ['7','30'], true) ? (int)$range : 7;

        $start = now()->startOfDay()->subDays($days - 1);
        $end = now()->endOfDay();

        $rows = Order::query()
            ->selectRaw('DATE(created_at) as d, SUM(grand_total) as total')
            ->whereBetween('created_at', [$start, $end])
            ->whereIn('status', ['shipped','completed'])
            ->groupBy('d')
            ->orderBy('d')
            ->get();

        $map = $rows->pluck('total', 'd')->toArray();

        $labels = [];
        $values = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i)->toDateString();
            $labels[] = Carbon::parse($date)->format('d M');
            $values[] = (int)($map[$date] ?? 0);
        }

        $totalRevenue = array_sum($values);

        $orderCount = Order::query()
            ->whereBetween('created_at', [$start, $end])
            ->whereIn('status', ['shipped','completed'])
            ->count();

        return view('admin.reports.sales', compact('labels','values','days','totalRevenue','orderCount'));
    }

    public function salesExport(Request $request)
{
    $range = $request->query('range', '7');
    $days = in_array($range, ['7','30'], true) ? (int)$range : 7;

    $start = now()->startOfDay()->subDays($days - 1);
    $end = now()->endOfDay();

    $data = Order::query()
        ->selectRaw('DATE(created_at) as d, SUM(grand_total) as total')
        ->whereBetween('created_at', [$start, $end])
        ->whereIn('status', ['shipped','completed'])
        ->groupBy('d')
        ->orderBy('d')
        ->get();

    $map = $data->pluck('total', 'd')->toArray();

    $rows = collect();
    for ($i = 0; $i < $days; $i++) {
        $date = $start->copy()->addDays($i)->toDateString();
        $rows->push([
            Carbon::parse($date)->timezone('Asia/Jakarta')->format('Y-m-d'),
            (int)($map[$date] ?? 0),
        ]);
    }

    $file = 'sales-report-' . now()->format('Y-m-d_His') . '.xlsx';

    // PAKAI SERVICE CONTAINER (tanpa Facade, tanpa DI class)
    return app('excel')->download(new SalesExport($rows), $file);
}


public function salesExportCsv(Request $request)
{
    $range = $request->query('range', '7');
    $days = in_array($range, ['7','30'], true) ? (int)$range : 7;

    $start = now()->startOfDay()->subDays($days - 1);
    $end = now()->endOfDay();

    // Sama seperti grafik: shipped + completed, dijumlah per hari
    $rowsDb = \App\Models\Order::query()
        ->selectRaw('DATE(created_at) as d, SUM(grand_total) as total')
        ->whereBetween('created_at', [$start, $end])
        ->whereIn('status', ['shipped','completed'])
        ->groupBy('d')
        ->orderBy('d')
        ->get();

    $map = $rowsDb->pluck('total', 'd')->toArray();

    $filename = 'sales-report-' . now()->format('Y-m-d_His') . '.csv';

    $headers = [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Content-Disposition' => 'attachment; filename="'.$filename.'"',
    ];

    return response()->stream(function () use ($days, $start, $map) {
        $out = fopen('php://output', 'w');

        // BOM biar Excel Windows kebaca UTF-8 (judul kolom aman)
        fwrite($out, "\xEF\xBB\xBF");

        // Header
        fputcsv($out, ['Tanggal', 'Pendapatan']);

        // Isi (tanggal lengkap biar ga bolong)
        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i)->toDateString();
            $total = (int)($map[$date] ?? 0);

            fputcsv($out, [$date, $total]);
        }

        fclose($out);
    }, 200, $headers);
}


}
