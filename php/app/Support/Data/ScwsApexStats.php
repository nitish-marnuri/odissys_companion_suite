<?php

namespace App\Support\Data;

use App\Models\ScwsQuestionnaire;
use ArielMejiaDev\LarapexCharts\LarapexChart;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class ScwsApexStats
{
    /**
     * @param  Collection<ScwsQuestionnaire>  $questionnaires
     */
    public function __construct(
        private readonly Collection $questionnaires,
        private LarapexChart $chart = new LarapexChart,
    ) {}

    public function getGraphData(): LarapexChart
    {
        $stats = config('questionnaires.scws.stats');

        $labels = $this->questionnaires->pluck(['created_at'])
            ->map(fn (Carbon $date) => $date->format('d/m/Y'))
            ->toArray();

        $total = $positiveThoughts = $positiveOutlook = [];

        foreach ($this->questionnaires as $questionnaire) {
            $positiveThoughts[] = $pt = $this->sumOfQuestions($questionnaire, $stats['positive_thoughts']);
            $positiveOutlook[] = $pf = $this->sumOfQuestions($questionnaire, $stats['positive_feelings']);
            $total[] = $pt + $pf;
        }

        $avg = array_fill(0, count($this->questionnaires), $stats['avg']);

        $apex = $this->chart->lineChart()
            ->setXAxis($this->questionnaires->map(fn ($q) => $q->createdAt()->format('d/m/Y'))->toArray()) // @phpstan-ignore-line
            ->setMarkers(['#52525b', '#4f46e5', '#2dd4bf', '#db2777'], 3, 5)
            ->setGrid()
            ->setDataset([
                [
                    'name' => 'Avg*',
                    'data' => $avg,
                ],
                [
                    'name' => 'Total',
                    'data' => $total,
                ],
                [
                    'name' => 'Positive thoughts',
                    'data' => $positiveThoughts,
                ],
                [
                    'name' => 'Positive feelings',
                    'data' => $positiveOutlook,
                ],
            ]);

        return $apex;
    }

    public function sumOfQuestions(ScwsQuestionnaire $questionnaire, array $questions): int
    {
        $score = 0;

        foreach ($questions as $questionNumber) {
            $score += $questionnaire->{'answer_'.$questionNumber};
        }

        return $score;
    }
}
