<?php

namespace App\Http\Controllers;

use App\Models\ScwsQuestionnaire;
use App\Models\SdqQuestionnaire;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function scws(): StreamedResponse
    {
        $this->authorize('export-questionnaires');

        return response()->streamDownload(function () {
            $stream = fopen('php://output', 'w');

            $query = ScwsQuestionnaire::query()
                ->where('completed', 1)
                ->select($columns = [
                    'participant_id',
                    'created_at',
                    'answer_1',
                    'answer_2',
                    'answer_3',
                    'answer_4',
                    'answer_5',
                    'answer_6',
                    'answer_7',
                    'answer_8',
                    'answer_9',
                    'answer_10',
                    'answer_11',
                    'answer_12',
                    'answer_13',
                    'answer_14',
                    'answer_15',
                ]);

            fputcsv($stream, $columns);

            /** @var ScwsQuestionnaire $questionnaire */
            foreach ($query->cursor() as $questionnaire) {
                fputcsv($stream, $questionnaire->toArray());
            }

            fclose($stream);
        }, date('Y-m-d_H-i-s').'_scws_export.csv');
    }

    public function sdq(): StreamedResponse
    {
        $this->authorize('export-questionnaires');

        return response()->streamDownload(function () {
            $stream = fopen('php://output', 'w');

            $query = SdqQuestionnaire::query()
                ->select($columns = [
                    'participant_id',
                    'created_at',
                    'answer_1',
                    'answer_2',
                    'answer_3',
                    'answer_4',
                    'answer_5',
                    'answer_6',
                    'answer_7',
                    'answer_8',
                    'answer_9',
                    'answer_10',
                    'answer_11',
                    'answer_12',
                    'answer_13',
                    'answer_14',
                    'answer_15',
                    'answer_16',
                    'answer_17',
                    'answer_18',
                    'answer_19',
                    'answer_20',
                    'answer_21',
                    'answer_22',
                    'answer_23',
                    'answer_24',
                    'answer_25',
                    'answer_26',
                    DB::raw('if(`answer_26` > 1, `answer_27`, null) as `answer_27`'),
                    DB::raw('if(`answer_26` > 1, `answer_28`, null) as `answer_28`'),
                    DB::raw('if(`answer_26` > 1, `answer_29`, null) as `answer_29`'),
                    DB::raw('if(`answer_26` > 1, `answer_30`, null) as `answer_30`'),
                    DB::raw('if(`answer_26` > 1, `answer_31`, null) as `answer_31`'),
                    DB::raw('if(`answer_26` > 1, `answer_32`, null) as `answer_32`'),
                ]);

            $headerWritten = false;

            /** @var SdqQuestionnaire $questionnaire */
            foreach ($query->cursor() as $questionnaire) {
                if (! $headerWritten) {
                    fputcsv($stream, array_keys($questionnaire->toArray()));
                    $headerWritten = true;
                }

                fputcsv($stream, $questionnaire->toArray());
            }

            fclose($stream);
        }, date('Y-m-d_H-i-s').'_sdq_export.csv');
    }
}
