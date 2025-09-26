<?php

namespace App\Support\Data;

use App\Models\ScwsQuestionnaire;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;

class ScwsStats
{
    private array $stats = [];

    private array $total = [];

    private array $positiveThoughts = [];

    private array $positiveOutlook = [];

    public function __construct(
        private $questionnaires = null,
    ) {
        $this->stats = config('questionnaires.scws.stats');
    }

    /**
     * @param  Collection<ScwsQuestionnaire>  $collection
     */
    private function summariseProgress(Collection $collection): Collection
    {
        $step = (int) floor(($collection->count() - 1) / 3);

        return $collection->filter(function ($item, $index) use ($step, $collection) {
            return $index === 0 || $index === $collection->count() - 1 || $index % $step === 0;
        })->values();
    }

    public function getGraphData(bool $abridged = false, int $aspectRatio = 2): array
    {
        if ($abridged && ($this->questionnaires->count() > 5)) {
            $this->questionnaires = $this->summariseProgress($this->questionnaires);
        }

        $labels = $this->questionnaires->pluck(['created_at'])
            ->map(fn (Carbon $date) => $date->format('d/m/Y'))
            ->toArray();

        foreach ($this->questionnaires as $questionnaire) {
            $this->score($questionnaire);
        }

        return [
            'type' => 'line',
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Positive thoughts',
                        'data' => $this->positiveThoughts,
                        'order' => 3,
                        'borderWidth' => 2,
                        'borderColor' => '#2dd4bf',
                        // 'borderDash' => [5, 5],
                        'hidden' => false,
                    ],
                    [
                        'label' => 'Positive feelings',
                        'data' => $this->positiveOutlook,
                        'order' => 4,
                        'borderWidth' => 2,
                        'borderColor' => '#db2777',
                        // 'borderDash' => [5, 5],
                        'hidden' => false,
                    ],
                    [
                        'label' => 'Total',
                        'data' => $this->total,
                        'fill' => true,
                        'order' => 1,
                        'borderWidth' => 2,
                        'borderColor' => '#4f46e5',
                        'backgroundColor' => 'rgb(79 70 229 / 0.1)',
                        'pointStyle' => $this->calcSdssPoints('style'),
                        'pointBorderColor' => $this->calcSdssPoints('color'),
                        'pointBackgroundColor' => $this->calcSdssPoints('color'),
                        'pointRadius' => 6,
                    ],
                    [
                        'label' => 'Avg*',
                        'data' => array_fill(0, count($this->questionnaires), $this->stats['avg']),
                        'borderWidth' => 1,
                        'borderColor' => '#52525b',
                        'borderDash' => [4, 4],
                        'pointRadius' => 0,
                        'hidden' => false,
                        'order' => 2,
                    ],
                    // [
                    //     'label' => 'Min',
                    //     'data' => array_fill(0, count($$this->questionnaires), $this->stats['min']),
                    //     'borderWidth' => 1,
                    //     'borderColor' => '#06b6d4',
                    //     'borderDash' => [2, 2],
                    //     'pointRadius' => 0,
                    // ],
                    // [
                    //     'label' => 'Max',
                    //     'data' => array_fill(0, count($this->questionnaires), $this->stats['max']),
                    //     'borderWidth' => 1,
                    //     'borderColor' => '#06b6d4',
                    //     'borderDash' => [2, 2],
                    //     'pointRadius' => 0,
                    // ],
                ],
            ],
            'options' => [
                'tension' => 0.25,
                'aspectRatio' => $aspectRatio,
                'scales' => [
                    'y' => [
                        'suggestedMin' => 0,
                        'suggestedMax' => 60,
                    ],
                ],
                'plugins' => [
                    'legend' => [
                        'position' => 'bottom',
                        'align' => 'start',
                    ],
                ],
            ],
        ];
    }

    public function score(ScwsQuestionnaire $questionnaire): int
    {
        $this->positiveThoughts[] = $pt = $this->sumOfQuestions($questionnaire, $this->stats['positive_thoughts']);
        $this->positiveOutlook[] = $pf = $this->sumOfQuestions($questionnaire, $this->stats['positive_feelings']);
        $this->total[] = $pt + $pf;

        return $pt + $pf;
    }

    public function sumOfQuestions(ScwsQuestionnaire $questionnaire, array $questions): int
    {
        $score = 0;

        foreach ($questions as $questionNumber) {
            $score += $questionnaire->{'answer_'.$questionNumber};
        }

        return $score;
    }

    public function calcSdssPoints(string $attr): array
    {
        $points = [];

        foreach ($this->questionnaires as $questionnaire) {
            if ($questionnaire->has_sdss_issues) {
                $points[] = ['style' => 'crossRot', 'color' => '#db2777'];

                continue;
            }

            $points[] = ['style' => 'circle', 'color' => '#4f46e5'];
        }

        return collect($points)->pluck($attr)->toArray();
    }
}
