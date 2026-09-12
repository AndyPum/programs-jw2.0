<?php

namespace App\Livewire\MidweekMeetings;

use Livewire\Component;
use App\Models\MidweekProgram;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Dompdf\Options;

class MidweekExportPDF extends Component
{
    private function monthName($m)
    {
        $meses = [1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April', 5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August', 9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'];
        return $meses[$m] ?? '';
    }

    private function formatWeekTitle(string $dateStr)
    {
        $monday = new \DateTime($dateStr);
        $sunday = (clone $monday)->modify('+6 days');

        $dayMonday = (int)$monday->format('j');
        $dayS      = (int)$sunday->format('j');
        $monthMon  = (int)$monday->format('n');
        $monthSun  = (int)$sunday->format('n');

        if ($monthMon === $monthSun) {
            return $dayMonday . ' - ' . $dayS . ' ' . $this->monthName($monthSun);
        } else {
            return $dayMonday . ' ' . $this->monthName($monthMon) . ' - ' . $dayS . ' ' . $this->monthName($monthSun);
        }
    }

    public function generate(string $week)
    {
        $selectedDate  = Carbon::parse($week);
        $selectedMonth = (int)$selectedDate->format('n');
        $selectedYear  = $selectedDate->format('Y');

        $m1 = ($selectedMonth % 2 === 0) ? $selectedMonth - 1 : $selectedMonth;
        $m2 = $m1 + 1;

        $startDate = Carbon::create($selectedYear, $m1, 1)->startOfMonth()->toDateString();
        $endDate = Carbon::create($selectedYear, $m2, 1)->endOfMonth()->toDateString();

        $programs = MidweekProgram::whereBetween('week_start', [$startDate, $endDate])
            ->orderBy('week_start', 'asc')
            ->get();

        if ($programs->isEmpty()) {
            abort(404, "No hay programas guardados para el bloque de " . $this->monthName($m1) . " y " . $this->monthName($m2));
        }

        $validWeeks = [];
        foreach ($programs as $prog) {
            $weekKeyString = is_object($prog->week_start) ? $prog->week_start->toDateString() : $prog->week_start;

            $validWeeks[$weekKeyString] = [
                'is_special' => $prog->is_special,
                'special_reason' => $prog->special_reason,
                'chairman' => $prog->chairman,
                'opening_song' => $prog->opening_song,
                'closing_song' => $prog->closing_song,
                'prayer' => $prog->prayer,
                'payload' => $prog->payload,
            ];
        }

        $html  = '<!DOCTYPE html><html><head><meta charset="UTF-8"><style>';
        $html .= '
            @page { margin: 0.2cm; }
            body { font-family: Helvetica, sans-serif; margin: 0; padding: 0; }
            .page-wrapper { page-break-after: always; width: 100%; }
            .page-wrapper:last-child { page-break-after: auto; }
            .header { text-align: center; margin-bottom: 3px; border-bottom: 2px solid #00308f; }
            .header h1 { margin: 0; font-size: 12pt; }
            .grid-table { width: 100%; border-spacing: 6px 8px; table-layout: fixed; border-collapse: separate; }
            .grid-td { width: 49%; vertical-align: top; padding: 2px; height: 490px; border: 0.5px solid #ddd; overflow: hidden; }
            .week-title { background-color: #f0f4f8; border-bottom: 1.5px solid #00308f; color: #00308f; font-weight: bold; text-align: center; padding: 2px; margin-bottom: 2px; font-size: 9pt; }
            .seccion-titulo { font-weight: bold; font-size: 9pt; padding: 1px 4px; margin-top: 2px; text-transform: uppercase; border-left: 4px solid #000; }
            .tesoros  { background: #eef6ff; border-left-color: #007bff; }
            .maestros { background: #f9f9f9; border-left-color: #a79428; }
            .vida     { background: #fff0f0; border-left-color: #be0615; }
            .row-table { width: 100%; border-collapse: collapse; }
            .row-table td { border-bottom: 0.5px dotted #ccc; padding: 2px 0; }
            .col-asignacion { width: 55%; text-align: left; font-size: 10pt; line-height: 1.0; }
            .col-persona    { width: 45%; text-align: right; font-weight: bold; font-size: 10pt; line-height: 1.0; }
            .tag-rol { font-weight: normal; font-size: 6pt; color: #666; font-style: italic; }
            .footer-week { margin-top: 2px; border-top: 1px solid #eee; padding-top: 1px; }
        ';
        $html .= '</style></head><body>';

        $chunks     = array_chunk($validWeeks, 4, true);
        $blockLabel = $this->monthName($m1) . " Y " . $this->monthName($m2) . " " . $selectedYear;

        foreach ($chunks as $pageWeeks) {
            $html .= '<div class="page-wrapper">';
            $html .= '<div class="header"><h1>LA LIBERTAD MONJAS</h1></div>';
            $html .= '<table class="grid-table">';

            $weekItems = array_values($pageWeeks);
            $weekKeys  = array_keys($pageWeeks);

            for ($row = 0; $row < 2; $row++) {
                $html .= '<tr>';
                for ($col = 0; $col < 2; $col++) {
                    $index = ($row * 2) + $col;
                    $html .= '<td class="grid-td">';

                    if (isset($weekItems[$index])) {
                        $wKey  = $weekKeys[$index];
                        $wData = $weekItems[$index];
                        $payload = $wData['payload'] ?? [];

                        $html .= '<div class="week-title">' . $this->formatWeekTitle($wKey) . '</div>';

                        if ($wData['is_special']) {
                            $html .= '<table class="row-table" style="border:none;"><tr>
                                        <td class="col-persona" style="border:none;"><span class="tag-rol">Presidente:</span> ' . htmlspecialchars($wData['chairman'] ?? '') . '</td>
                                      </tr></table>';
                            $html .= '<div style="text-align:center; padding:30px 10px;">
                                        <div style="font-size:10pt; font-weight:bold; color:#00308f; text-transform:uppercase; margin-bottom:10px;">SEMANA ESPECIAL</div>
                                        <div style="font-size:9pt; line-height:1.5;">' . nl2br(htmlspecialchars($wData['special_reason'] ?? '')) . '</div>
                                      </div>';
                        } else {
                            $html .= '<table class="row-table" style="border:none;"><tr>
                                        <td class="col-asignacion" style="border:none;">Canción: ' . htmlspecialchars($wData['opening_song'] ?? '') . '</td>
                                        <td class="col-persona" style="border:none;"><span class="tag-rol">Presidente:</span> ' . htmlspecialchars($wData['chairman'] ?? '') . '</td>
                                      </tr></table>';

                            // Treasures
                            $html .= '<div class="seccion-titulo tesoros">TESOROS</div>';
                            foreach ($payload['treasures'] ?? [] as $idx => $rowItem) {
                                $min    = !empty($rowItem['minutes']) ? " ({$rowItem['minutes']} min.)" : '';
                                $txt    = $rowItem['assignment'] ?? '';
                                $nombre = $rowItem['name'] ?? '';
                                $html  .= '<table class="row-table" style="border:0.5px solid #ccc; border-radius:3px; margin-bottom:2px;"><tr>
                                             <td class="col-asignacion" style="border-bottom:none; padding:4px 6px;">' . ($idx + 1) . '. ' . htmlspecialchars($txt . $min) . '</td>
                                             <td class="col-persona" style="border-bottom:none; padding:4px 6px;">' . htmlspecialchars($nombre) . '</td>
                                           </tr></table>';
                            }

                            // Field Ministry (Maestros)
                            if (!empty($payload['field_ministry'])) {
                                $html .= '<div class="seccion-titulo maestros">MAESTROS</div>';
                                foreach ($payload['field_ministry'] as $idx => $rowItem) {
                                    $min        = !empty($rowItem['minutes']) ? " ({$rowItem['minutes']} min.)" : '';
                                    $txt        = $rowItem['assignment'] ?? '';
                                    $est        = $rowItem['student'] ?? '';
                                    $ayu        = $rowItem['assistant'] ?? '';
                                    $nombreHTML = htmlspecialchars($est) . ' <span class="tag-rol">(Est.)</span>';
                                    if (!empty($ayu)) $nombreHTML .= '<br>' . htmlspecialchars($ayu) . ' <span class="tag-rol">(Ayu.)</span>';

                                    $html .= '<table class="row-table"><tr>
                                                <td class="col-asignacion">' . ($idx + 1) . '. ' . htmlspecialchars($txt . $min) . '</td>
                                                <td class="col-persona">' . $nombreHTML . '</td>
                                              </tr></table>';
                                }
                            }

                            // Christian Living (Vida Cristiana)
                            if (!empty($payload['christian_living'])) {
                                $html .= '<div class="seccion-titulo vida">VIDA CRISTIANA</div>';
                                foreach ($payload['christian_living'] as $idx => $rowItem) {
                                    $min    = !empty($rowItem['minutes']) ? " ({$rowItem['minutes']} min.)" : '';
                                    $txt    = $rowItem['assignment'] ?? '';
                                    $nombreHTML = '';

                                    if (isset($rowItem['type']) && $rowItem['type'] === 'song') {
                                        $txt = !empty($rowItem['song_number']) ? 'Canción ' . $rowItem['song_number'] : 'Canción';
                                        $min = '';
                                    } elseif (str_contains(mb_strtolower($txt), 'estudio')) {
                                        $nombreHTML = htmlspecialchars($rowItem['name'] ?? '') . ' <span class="tag-rol">(Cond.)</span>';
                                        if (!empty($rowItem['reader'])) $nombreHTML .= '<br>' . htmlspecialchars($rowItem['reader']) . ' <span class="tag-rol">(Lect.)</span>';
                                    } else {
                                        $nombreHTML = htmlspecialchars($rowItem['name'] ?? '');
                                    }

                                    $html .= '<table class="row-table"><tr>
                                                <td class="col-asignacion">' . ($idx + 1) . '. ' . htmlspecialchars($txt . $min) . '</td>
                                                <td class="col-persona">' . $nombreHTML . '</td>
                                              </tr></table>';
                                }
                            }

                            $html .= '<div class="footer-week"><table class="row-table" style="border:none;">
                                        <tr><td class="col-asignacion" style="border:none;">Canción final: ' . htmlspecialchars($wData['closing_song'] ?? '') . '</td>
                                            <td class="col-persona" style="border:none;"><span class="tag-rol">Oración:</span> ' . htmlspecialchars($wData['prayer'] ?? '') . '</td></tr>
                                      </table></div>';
                        }
                    }
                    $html .= '</td>';
                }
                $html .= '</tr>';
            }
            $html .= '</table></div>';
        }

        $html .= '</body></html>';

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        return $dompdf->stream("Programa_" . $blockLabel . ".pdf", ["Attachment" => false]);
    }
}
