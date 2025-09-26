<?php

namespace App\Support\Data;

use App\Models\ResilienceQuestionnaire;
use Illuminate\Database\Eloquent\Collection;

class NmrqStats
{
    /**
     * @param  Collection<ResilienceQuestionnaire>  $questionnaires
     */
    public function __construct(
        private readonly Collection $questionnaires,
    ) {}

    public function getGraphData(int $aspectRatio = 2): array
    {
        $labels = ['Initial'];

        if ($this->questionnaires->count() > 1) {
            $labels[] = 'Latest';
        }

        $scores = $this->questionnaires->pluck(['score']);
        $bookends = [
            $scores->first(),
        ];

        if ($this->questionnaires->count() > 1) {
            $bookends[] = $scores->last();
        }

        return [
            'type' => 'bar',
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Score',
                        'data' => $bookends,
                        'fill' => true,
                        'borderWidth' => 2,
                        'borderColor' => ['#2dd4bf', 'rgb(79 70 229)'],
                        'backgroundColor' => ['rgba(45 212 191 / 0.1)', 'rgba(79 70 229 / 0.1)'],
                        'pointBorderColor' => 'rgb(79 70 229)',
                        'pointBackgroundColor' => 'rgb(79 70 229)',
                        'pointRadius' => 6,
                        'order' => 1,
                    ],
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
                        'display' => false,
                        'position' => 'bottom',
                        'align' => 'start',
                    ],
                ],
            ],
        ];
    }
}
