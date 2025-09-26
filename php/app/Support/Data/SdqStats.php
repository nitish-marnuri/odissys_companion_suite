<?php

namespace App\Support\Data;

class SdqStats
{
    public function __construct(
        private $questionnaires = null,
    ) {}

    public function getGraphData(int $aspectRatio = 2): array
    {
        $labels = ['Typical', 'Inital'];

        if ($this->questionnaires->count() > 1) {
            $labels[] = 'Latest';
        }

        $bookends = [
            10,
            $this->questionnaires->first()->calculateScores()['Total'],
        ];

        if ($this->questionnaires->count() > 1) {
            $bookends[] = $this->questionnaires->last()->calculateScores()['Total'];
        }

        return [
            'type' => 'bar',
            'data' => [
                'labels' => $labels,
                'datasets' => [
                    [
                        'label' => 'Total',
                        'data' => $bookends,
                        'fill' => true,
                        'borderWidth' => 2,
                        'borderColor' => ['#52525b', 'rgb(45 212 191)', 'rgb(79 70 229)'],
                        'backgroundColor' => ['rgba(82 82 91 / 0.1)', 'rgba(45 212 191 / 0.1)', 'rgba(79 70 229 / 0.1)'],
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
                        'suggestedMax' => 40,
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

    public function getBreakdownGraphData(int $aspectRatio = 1): array
    {
        $labels = [
            'Emotional symptoms',
            'Conduct difficulties',
            'Hyperactivity / Inattention',
            'Peer difficulties',
            'Prosocial',
        ];

        $scores = collect([]);

        foreach ($this->questionnaires as $questionnaire) {
            $scores->push($questionnaire->calculateScores());
        }

        $datasets = [];

        if ($this->questionnaires->count() > 1) {
            $datasets[] = [
                'label' => 'Latest',
                'data' => array_slice(array_values($scores->last()), 1, 5),
                'fill' => true,
                'borderWidth' => 2,
                'backgroundColor' => 'rgba(99, 102, 241, 0.1)',
                'borderColor' => 'rgb(99, 102, 241)',
                'pointBackgroundColor' => 'rgb(99, 102, 241)',
                'pointBorderColor' => '#fff',
                'pointHoverBackgroundColor' => '#fff',
                'pointHoverBorderColor' => 'rgb(99, 102, 241)',
            ];
        }

        $datasets[] = [
            'label' => 'Initial',
            'data' => array_slice(array_values($scores->first()), 1, 5),
            'fill' => true,
            'borderWidth' => 2,
            'borderColor' => '#2dd4bf',
            'backgroundColor' => 'rgba(45 212 191 / 0.1)',
            'pointBackgroundColor' => '#2dd4bf',
            'pointBorderColor' => '#fff',
            'pointHoverBackgroundColor' => '#fff',
            'pointHoverBorderColor' => '#2dd4bf',
        ];

        $datasets[] = [
            'label' => 'Typical',
            'data' => [3, 2, 4, 3, 7],
            'fill' => false,
            'borderWidth' => 1,
            'borderColor' => '#52525b',
            'borderDash' => [4, 4],
        ];

        // $datasets[] = [
        //     'label' => 'High',
        //     'data' => [6, 6, 6, 6, 6],
        //     'fill' => false,
        //     'borderWidth' => 1,
        //     'borderColor' => 'red',
        //     'borderDash' => [4, 4],
        //     'pointRadius' => 0,
        // ];

        // $datasets[] = [
        //     'label' => 'Medium',
        //     'data' => [4, 4, 4, 4, 4],
        //     'fill' => false,
        //     'borderWidth' => 1,
        //     'borderColor' => 'yellow',
        //     'borderDash' => [4, 4],
        //     'pointRadius' => 0,
        // ];

        // $datasets[] = [
        //     'label' => 'Low',
        //     'data' => [2, 2, 2, 2, 2],
        //     'fill' => false,
        //     'borderWidth' => 1,
        //     'borderColor' => 'green',
        //     'borderDash' => [4, 4],
        //     'pointRadius' => 0,
        // ];

        return [
            'type' => 'radar',
            'data' => [
                'labels' => $labels,
                'datasets' => $datasets,
            ],
            'options' => [
                'aspectRatio' => $aspectRatio,
                'plugins' => [
                    'legend' => [
                        'position' => 'bottom',
                        'labels' => [
                            'font' => [
                                'size' => 12,
                            ],
                        ],
                    ],
                ],
                'scales' => [
                    'r' => [
                        'angleLines' => [
                            'display' => false,
                        ],
                        'suggestedMin' => 1,
                        'suggestedMax' => 10,
                    ],
                ],
                'interaction' => [
                    'intersect' => false,
                ],
            ],
        ];
    }
}
