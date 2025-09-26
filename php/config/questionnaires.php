<?php

return [
    'scws' => [
        'questions' => [
            'Recently, how often have you thought good things will happen in your life?',
            'How often have you told the truth lately?',
            'Recently, how often have you been able to make decisions easily?',
            'How often have you been able to find lots of fun things to do recently?',
            'How often have you felt that you are good at things lately?',
            'How often have you thought that people care about you lately?',
            'How often have you liked people you meet on a day to day basis?',
            'Recently, how often have you thought that there are many things that you can be proud of?',
            'How often have you felt calm lately?',
            'How often have you been in a good mood lately?',
            'How often have you enjoyed what each new day brings lately?',
            'Recently, how often have you been getting on well with people?',
            'How often have you been sharing your things lately?',
            'How often have you been cheerful about things recently?',
            'How often have you been feeling relaxed lately?',
        ],

        'options' => [
            1 => 'Never',
            2 => 'Not much of the time',
            3 => 'Some of the time',
            4 => 'Quite a lot of the time',
            5 => 'All of the time',
        ],

        'stats' => [
            'min' => 39,
            'max' => 48,
            'avg' => 44,
            'positive_thoughts' => [
                1,
                3,
                4,
                5,
                6,
                8,
            ],
            'positive_feelings' => [
                9,
                10,
                11,
                12,
                14,
                15,
            ],
        ],
    ],

    'sdq' => [
        'sections' => [
            [
                'questions' => [
                    'I try to be nice to people. I care about their feelings',
                    'I am restless, I cannot stay still for very long',
                    'I get a lot of headaches, stomach aches or sickness',
                    'I usually share with others (food, games, pens etc.)',
                    'I can get very angry and can often lose my temper',
                    'I am usually on my own, I generally play alone or keep to myself',
                    'I usually do as I’m told',
                    'I worry a lot',
                    'I am helpful if someone is hurt, upset or feeling ill',
                    'I am constantly fidgeting or squirming',
                    'I have one good friend or more',
                    'I fight a lot',
                    'I am often unhappy, downhearted or tearful',
                    'Other people my age generally like me',
                    'I am easily distracted, I find it difficult to concentrate',
                    'I am nervous in new situations. I can lose confidence easily',
                    'I am kind to younger children',
                    'I am often accused of lying or cheating',
                    'Other children pick on me or bully me',
                    'I often volunteer to help others (parents, teachers, children etc.)',
                    'I think before i do things',
                    'I take things that are not mine from home, school or elsewhere',
                    'I get on better with adults than people my own age',
                    'I have many fears, I can be easily scared',
                    'I finish the work I am doing, my attention is good',
                ],

                'options' => [
                    1 => 'Not true',
                    2 => 'Somewhat true',
                    3 => 'Certainly true',
                ],
            ],

            [
                'questions' => [
                    'Do you have any difficulties in one or more of the following areas? Emotions, concentration, behaviour, or being able to get on with people',
                ],

                'options' => [
                    1 => 'No',
                    2 => 'Yes - Minor difficulties',
                    3 => 'Yes - Definite difficulties',
                    4 => 'Yes - Severe difficulties',
                ],
            ],

            // To only be answered if yes is selected above
            [
                'questions' => [
                    [
                        'question' => 'How long have these difficulties been present?',

                        'options' => [
                            0 => 'N/A',
                            1 => 'Less than a month',
                            2 => '1-5 months',
                            3 => '6-12 months',
                            4 => 'Over a year',
                        ],
                    ],
                    'Do the difficulties interfere with your home life?',
                    'Do the difficulties interfere with your friendships?',
                    'Do the difficulties interfere with your classroom learning?',
                    'Do the difficulties interfere with your leisure activities?',
                    'Do the difficulties make it harder for those around you (family, friends, teachers etc.)?',
                ],

                'options' => [
                    0 => 'N/A',
                    1 => 'Not at all',
                    2 => 'Only a little',
                    3 => 'Quite a lot',
                    4 => 'A great deal',
                ],
            ],
        ],
        'scoring' => [
            'Emotional symptoms' => [
                'min' => 0,
                'max' => 10,
                'avg' => '2-3',
                'weight' => [
                    'answer_3' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_8' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_13' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_16' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_24' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                ],
            ],
            'Conduct difficulties' => [
                'min' => 0,
                'max' => 10,
                'avg' => '1-2',
                'weight' => [
                    'answer_5' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_7' => [
                        1 => 2,
                        2 => 1,
                        3 => 0,
                    ],
                    'answer_12' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_18' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_22' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                ],
            ],
            'Hyperactivity / Inattention' => [
                'min' => 0,
                'max' => 10,
                'avg' => '3-4',
                'weight' => [
                    'answer_2' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_10' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_15' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_21' => [
                        1 => 2,
                        2 => 1,
                        3 => 0,
                    ],
                    'answer_25' => [
                        1 => 2,
                        2 => 1,
                        3 => 0,
                    ],
                ],
            ],
            'Peer difficulties' => [
                'min' => 0,
                'max' => 10,
                'avg' => '2-3',
                'weight' => [
                    'answer_6' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_11' => [
                        1 => 2,
                        2 => 1,
                        3 => 0,
                    ],
                    'answer_14' => [
                        1 => 2,
                        2 => 1,
                        3 => 0,
                    ],
                    'answer_19' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_23' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                ],
            ],
            'Prosocial' => [
                'min' => 0,
                'max' => 10,
                'avg' => '7-8',
                'weight' => [
                    'answer_1' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_4' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_9' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_17' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                    'answer_20' => [
                        1 => 0,
                        2 => 1,
                        3 => 2,
                    ],
                ],
            ],
        ],
    ],

    'resilience' => [
        'questions' => [
            [
                'In a difficult spot, I turn at once to what can be done to put things right.',
                '(When things go wrong, I like to try and fix the problem)',
            ],
            [
                'I influence where I can, rather than worrying about what I can’t influence.',
                '(I don’t worry about things I cannot control)',
            ],
            [
                'I don’t take criticism personally.',
                '(When people say mean things, they don’t often stay with me)',
            ],
            [
                'I generally manage to keep things in perspective.',
                '(I try not to blow situations out of proportion or over-think things)',
            ],
            [
                'I am calm in a crisis.',
                '(When things go wrong, I am able to keep calm)',
            ],
            [
                'I am good at finding solutions to problems.',
                '',
            ],
            [
                'I wouldn’t describe myself as an anxious person.',
                '(very anxious = 1, no anxiety = 5)',
            ],
            [
                'I tend to avoid conflict.',
                '(I try not to get into arguments or fights, and don’t get involved if they happen around me)',
            ],
            [
                'I try to control events rather than being a victim of circumstances.',
                '(I feel like I know what to do when things seem to get out of control or tense)',
            ],
            [
                'I trust my intuition.',
                '(When I get a good or bad feeling about something, i trust that gut feeling)',
            ],
            [
                'I manage my stress levels well.',
                '(When I get stressed, I find it easy to calm down rather than stay stressed for a long time)',
            ],
            [
                'I feel confident and secure in my position.',
                '(I consider myself to be generally confident)',
            ],
        ],

        'options' => [
            'unanswered' => [
                1 => 'Strongly disagree',
                2 => 'Somewhat disagree',
                3 => 'Neither agree or disagree',
                4 => 'Somewhat agree',
                5 => 'Strongly agree',
            ],
            'answered' => [
                1 => 'Strongly disagreed',
                2 => 'Somewhat disagreed',
                3 => 'Neither agreed or disagreed',
                4 => 'Somewhat agreed',
                5 => 'Strongly agreed',
            ],
        ],

        'outcomes' => [
            'developing' => 'This score indicates that while they may not always feel completely helpless in the face of challenges, there is great potential for them to enhance certain aspects of their behaviour and cultivate a stronger sense of resilience.',
            'established' => 'This score suggests that young individuals may experience challenging days where things don’t always go as planned, but they consistently exhibit a determined attitude and rarely feel inclined to give up.',
            'strong' => 'This above-average score indicates their exceptional ability to adapt to unexpected challenges and effectively transform setbacks into valuable opportunities. Their track record showcases their proficiency in embracing adversity and using it as a catalyst for growth.',
            'exceptional' => 'This score highlights their remarkable ability to bounce back from adversity, consistently demonstrating an unwavering resilience no matter what challenges life throws their way. They possess an exceptional track record of overcoming obstacles and effectively adapting to the ups and downs of life.',
        ],
    ],

    'feedback' => [
        'questions' => [
            'Did/Do you enjoy the sessions?',
            'Did/Do you find it easy to talk in sessions?',
        ],

        'outcomes' => [
            'outcome_undefined' => 'Did/Do you feel like the sessions have helped?',
            'outcome_confidence' => 'Did/Do you feel like the sessions have helped your confidence?',
            'outcome_attitude' => 'Did/Do you feel like the sessions have helped your attitude?',
            'outcome_attendance' => 'Did/Do you feel like the sessions have helped your attendance?',
            'outcome_self_esteem' => 'Did/Do you feel like the sessions have helped your self esteem?',
            'outcome_positivity' => 'Did/Do you feel like the sessions have helped your positivity?',
        ],

        'options' => [
            1 => 'Not at all',
            2 => 'Not really',
            3 => 'Don’t know',
            4 => 'A little',
            5 => 'Very much',
        ],
    ],
];
