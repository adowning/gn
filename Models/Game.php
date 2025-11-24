<?php

namespace Models;

class Game implements \ArrayAccess
{
    private array $originalData;
    private array $changedData = [];
    private bool $isModified = false;

    public string|int $id;
    public string $name;
    public int $shop_id;
    public float $stat_in = 0;
    public float $stat_out = 0;
    public int $bids = 0;
    public float $denomination = 1.0;
    public string $slotViewState = '';
    public string $bet = '0.1,0.2,0.5,1,2,5';
    public array $jp_config = [];
    public float $rezerv = 100;
    public bool $view = true;
    public string $advanced = '';
    public string $lines_percent_config_spin = '';
    public string $lines_percent_config_spin_bonus = '';
    public string $lines_percent_config_bonus = '';
    public string $lines_percent_config_bonus_bonus = '';
    public $shortNames = [
        'Low',
        'Medium',
        'High'
    ];
    //  lines_percent_config_spin = 
    //             lines_percent_config_spin_bonus
    //             lines_percent_config_bonus
    //             lines_percent_config_bonus_bonus
    // Lines percent config storage
    private array $linesPercentConfigs = [];
    public static $values = [
        'jp_1_percent' => [
            '1',
            '0.9',
            '0.8',
            '0.7',
            '0.6',
            '0.5',
            '0.4',
            '0.3',
            '0.2',
            '0.1'
        ],
        'jp_2_percent' => [
            '1',
            '0.9',
            '0.8',
            '0.7',
            '0.6',
            '0.5',
            '0.4',
            '0.3',
            '0.2',
            '0.1'
        ],
        'jp_3_percent' => [
            '1',
            '0.9',
            '0.8',
            '0.7',
            '0.6',
            '0.5',
            '0.4',
            '0.3',
            '0.2',
            '0.1'
        ],
        'jp_4_percent' => [
            '1',
            '0.9',
            '0.8',
            '0.7',
            '0.6',
            '0.5',
            '0.4',
            '0.3',
            '0.2',
            '0.1'
        ],
        'jp_5_percent' => [
            '1',
            '0.9',
            '0.8',
            '0.7',
            '0.6',
            '0.5',
            '0.4',
            '0.3',
            '0.2',
            '0.1'
        ],
        'jp_6_percent' => [
            '1',
            '0.9',
            '0.8',
            '0.7',
            '0.6',
            '0.5',
            '0.4',
            '0.3',
            '0.2',
            '0.1'
        ],
        'jp_7_percent' => [
            '1',
            '0.9',
            '0.8',
            '0.7',
            '0.6',
            '0.5',
            '0.4',
            '0.3',
            '0.2',
            '0.1'
        ],
        'jp_8_percent' => [
            '1',
            '0.9',
            '0.8',
            '0.7',
            '0.6',
            '0.5',
            '0.4',
            '0.3',
            '0.2',
            '0.1'
        ],
        'jp_9_percent' => [
            '1',
            '0.9',
            '0.8',
            '0.7',
            '0.6',
            '0.5',
            '0.4',
            '0.3',
            '0.2',
            '0.1'
        ],
        'jp_10_percent' => [
            '1',
            '0.9',
            '0.8',
            '0.7',
            '0.6',
            '0.5',
            '0.4',
            '0.3',
            '0.2',
            '0.1'
        ],
        'random_keys' => [
            '74_80' => [
                74,
                80
            ],
            '82_88' => [
                82,
                88
            ],
            '90_96' => [
                90,
                96
            ]
        ],
        'random_values' => [
            3,
            4,
            5,
            6,
            7,
            8,
            9,
            10,
            12,
            15,
            18,
            20,
            22,
            25,
            28,
            30,
            40,
            50,
            100
        ],
        'bet' => [
            '0.01, 0.02, 0.05, 0.10, 0.20, 1.00, 5.00, 10.00, 20.00',
            '0.10, 0.20, 0.30, 0.40, 0.50, 0.60, 0.70, 0.80, 0.90, 1.00, 5.00, 10.00',
            '10, 20, 50, 100',
            '1.00, 5.00, 10.00, 20.00',
        ],
        'winline1' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'winline3' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'winline5' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'winline7' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'winline9' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'winline10' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'garant_win1' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'garant_win3' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'garant_win5' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'garant_win7' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'garant_win9' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'garant_win10' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'winbonus1' => [
            1,
            50,
            100,
            200,
            500,
            1000
        ],
        'winbonus3' => [
            1,
            50,
            100,
            200,
            500,
            1000
        ],
        'winbonus5' => [
            1,
            50,
            100,
            200,
            500,
            1000
        ],
        'winbonus7' => [
            1,
            50,
            100,
            200,
            500,
            1000
        ],
        'winbonus9' => [
            1,
            50,
            100,
            200,
            500,
            1000
        ],
        'winbonus10' => [
            1,
            50,
            100,
            200,
            500,
            1000
        ],
        'garant_bonus1' => [
            1,
            50,
            100,
            200,
            500,
            1000
        ],
        'garant_bonus3' => [
            1,
            50,
            100,
            200,
            500,
            1000
        ],
        'garant_bonus5' => [
            1,
            50,
            100,
            200,
            500,
            1000
        ],
        'garant_bonus7' => [
            1,
            50,
            100,
            200,
            500,
            1000
        ],
        'garant_bonus9' => [
            1,
            50,
            100,
            200,
            500,
            1000
        ],
        'garant_bonus10' => [
            1,
            50,
            100,
            200,
            500,
            1000
        ],
        'winline_bonus1' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'winline_bonus3' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'winline_bonus5' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'winline_bonus7' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'winline_bonus9' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'winline_bonus10' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'garant_win_bonus1' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'garant_win_bonus3' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'garant_win_bonus5' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'garant_win_bonus7' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'garant_win_bonus9' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'garant_win_bonus10' => [
            1,
            5,
            10,
            20,
            50,
            100
        ],
        'match_winline1' => [
            '2, 5, 5, 5, 4, 2, 1, 2, 2, 3, 4, 5, 3, 2, 2, 5, 4, 2, 3, 1, 10, 20',
            '8, 8, 10, 10, 4, 4, 2, 4, 10, 10, 8, 2, 1, 3, 7, 10, 1, 3, 5, 5, 10, 20',
            '1, 7, 12, 3, 17, 1, 9, 11, 13, 15, 14, 18, 9, 7, 3, 11, 2, 7, 5, 9, 10, 20'
        ],
        'match_winline3' => [
            '2, 5, 5, 5, 4, 2, 1, 2, 2, 3, 4, 5, 3, 2, 2, 5, 4, 2, 3, 1, 10, 20',
            '8, 8, 10, 10, 4, 4, 2, 4, 10, 10, 8, 2, 1, 3, 7, 10, 1, 3, 5, 5, 10, 20',
            '1, 7, 12, 3, 17, 1, 9, 11, 13, 15, 14, 18, 9, 7, 3, 11, 2, 7, 5, 9, 10, 20'
        ],
        'match_winline5' => [
            '2, 5, 5, 5, 4, 2, 1, 2, 2, 3, 4, 5, 3, 2, 2, 5, 4, 2, 3, 1, 10, 20',
            '8, 8, 10, 10, 4, 4, 2, 4, 10, 10, 8, 2, 1, 3, 7, 10, 1, 3, 5, 5, 10, 20',
            '1, 7, 12, 3, 17, 1, 9, 11, 13, 15, 14, 18, 9, 7, 3, 11, 2, 7, 5, 9, 10, 20'
        ],
        'match_winline7' => [
            '2, 5, 5, 5, 4, 2, 1, 2, 2, 3, 4, 5, 3, 2, 2, 5, 4, 2, 3, 1, 10, 20',
            '8, 8, 10, 10, 4, 4, 2, 4, 10, 10, 8, 2, 1, 3, 7, 10, 1, 3, 5, 5, 10, 20',
            '1, 7, 12, 3, 17, 1, 9, 11, 13, 15, 14, 18, 9, 7, 3, 11, 2, 7, 5, 9, 10, 20'
        ],
        'match_winline9' => [
            '2, 5, 5, 5, 4, 2, 1, 2, 2, 3, 4, 5, 3, 2, 2, 5, 4, 2, 3, 1, 10, 20',
            '8, 8, 10, 10, 4, 4, 2, 4, 10, 10, 8, 2, 1, 3, 7, 10, 1, 3, 5, 5, 10, 20',
            '1, 7, 12, 3, 17, 1, 9, 11, 13, 15, 14, 18, 9, 7, 3, 11, 2, 7, 5, 9, 10, 20'
        ],
        'match_winline10' => [
            '2, 5, 5, 5, 4, 2, 1, 2, 2, 3, 4, 5, 3, 2, 2, 5, 4, 2, 3, 1, 10, 20',
            '8, 8, 10, 10, 4, 4, 2, 4, 10, 10, 8, 2, 1, 3, 7, 10, 1, 3, 5, 5, 10, 20',
            '1, 7, 12, 3, 17, 1, 9, 11, 13, 15, 14, 18, 9, 7, 3, 11, 2, 7, 5, 9, 10, 20'
        ],
        'match_winbonus1' => [
            '101, 122, 82, 118, 134, 59, 86, 87, 73, 103, 121, 133, 75, 133, 97, 78, 150, 107, 98, 67',
            '115, 105, 222, 199, 196, 170, 120, 189, 240, 126, 194, 210, 194, 143, 164, 147, 246, 104, 201, 245',
            '185, 343, 450, 288, 315, 243, 302, 259, 376, 338, 431, 229, 272, 265, 150, 226, 441, 460, 478, 273'
        ],
        'match_winbonus3' => [
            '101, 122, 82, 118, 134, 59, 86, 87, 73, 103, 121, 133, 75, 133, 97, 78, 150, 107, 98, 67',
            '115, 105, 222, 199, 196, 170, 120, 189, 240, 126, 194, 210, 194, 143, 164, 147, 246, 104, 201, 245',
            '185, 343, 450, 288, 315, 243, 302, 259, 376, 338, 431, 229, 272, 265, 150, 226, 441, 460, 478, 273'
        ],
        'match_winbonus5' => [
            '101, 122, 82, 118, 134, 59, 86, 87, 73, 103, 121, 133, 75, 133, 97, 78, 150, 107, 98, 67',
            '115, 105, 222, 199, 196, 170, 120, 189, 240, 126, 194, 210, 194, 143, 164, 147, 246, 104, 201, 245',
            '185, 343, 450, 288, 315, 243, 302, 259, 376, 338, 431, 229, 272, 265, 150, 226, 441, 460, 478, 273'
        ],
        'match_winbonus7' => [
            '101, 122, 82, 118, 134, 59, 86, 87, 73, 103, 121, 133, 75, 133, 97, 78, 150, 107, 98, 67',
            '115, 105, 222, 199, 196, 170, 120, 189, 240, 126, 194, 210, 194, 143, 164, 147, 246, 104, 201, 245',
            '185, 343, 450, 288, 315, 243, 302, 259, 376, 338, 431, 229, 272, 265, 150, 226, 441, 460, 478, 273'
        ],
        'match_winbonus9' => [
            '101, 122, 82, 118, 134, 59, 86, 87, 73, 103, 121, 133, 75, 133, 97, 78, 150, 107, 98, 67',
            '115, 105, 222, 199, 196, 170, 120, 189, 240, 126, 194, 210, 194, 143, 164, 147, 246, 104, 201, 245',
            '185, 343, 450, 288, 315, 243, 302, 259, 376, 338, 431, 229, 272, 265, 150, 226, 441, 460, 478, 273'
        ],
        'match_winbonus10' => [
            '101, 122, 82, 118, 134, 59, 86, 87, 73, 103, 121, 133, 75, 133, 97, 78, 150, 107, 98, 67',
            '115, 105, 222, 199, 196, 170, 120, 189, 240, 126, 194, 210, 194, 143, 164, 147, 246, 104, 201, 245',
            '185, 343, 450, 288, 315, 243, 302, 259, 376, 338, 431, 229, 272, 265, 150, 226, 441, 460, 478, 273'
        ],
        'match_winline_bonus1' => [
            '2, 5, 5, 5, 4, 2, 1, 2, 2, 3, 4, 5, 3, 2, 2, 5, 4, 2, 3, 1, 10, 20',
            '8, 8, 10, 10, 4, 4, 2, 4, 10, 10, 8, 2, 1, 3, 7, 10, 1, 3, 5, 5, 10, 20',
            '1, 7, 12, 3, 17, 1, 9, 11, 13, 15, 14, 18, 9, 7, 3, 11, 2, 7, 5, 9, 10, 20'
        ],
        'match_winline_bonus3' => [
            '2, 5, 5, 5, 4, 2, 1, 2, 2, 3, 4, 5, 3, 2, 2, 5, 4, 2, 3, 1, 10, 20',
            '8, 8, 10, 10, 4, 4, 2, 4, 10, 10, 8, 2, 1, 3, 7, 10, 1, 3, 5, 5, 10, 20',
            '1, 7, 12, 3, 17, 1, 9, 11, 13, 15, 14, 18, 9, 7, 3, 11, 2, 7, 5, 9, 10, 20'
        ],
        'match_winline_bonus5' => [
            '2, 5, 5, 5, 4, 2, 1, 2, 2, 3, 4, 5, 3, 2, 2, 5, 4, 2, 3, 1, 10, 20',
            '8, 8, 10, 10, 4, 4, 2, 4, 10, 10, 8, 2, 1, 3, 7, 10, 1, 3, 5, 5, 10, 20',
            '1, 7, 12, 3, 17, 1, 9, 11, 13, 15, 14, 18, 9, 7, 3, 11, 2, 7, 5, 9, 10, 20'
        ],
        'match_winline_bonus7' => [
            '2, 5, 5, 5, 4, 2, 1, 2, 2, 3, 4, 5, 3, 2, 2, 5, 4, 2, 3, 1, 10, 20',
            '8, 8, 10, 10, 4, 4, 2, 4, 10, 10, 8, 2, 1, 3, 7, 10, 1, 3, 5, 5, 10, 20',
            '1, 7, 12, 3, 17, 1, 9, 11, 13, 15, 14, 18, 9, 7, 3, 11, 2, 7, 5, 9, 10, 20'
        ],
        'match_winline_bonus9' => [
            '2, 5, 5, 5, 4, 2, 1, 2, 2, 3, 4, 5, 3, 2, 2, 5, 4, 2, 3, 1, 10, 20',
            '8, 8, 10, 10, 4, 4, 2, 4, 10, 10, 8, 2, 1, 3, 7, 10, 1, 3, 5, 5, 10, 20',
            '1, 7, 12, 3, 17, 1, 9, 11, 13, 15, 14, 18, 9, 7, 3, 11, 2, 7, 5, 9, 10, 20'
        ],
        'match_winline_bonus10' => [
            '2, 5, 5, 5, 4, 2, 1, 2, 2, 3, 4, 5, 3, 2, 2, 5, 4, 2, 3, 1, 10, 20',
            '8, 8, 10, 10, 4, 4, 2, 4, 10, 10, 8, 2, 1, 3, 7, 10, 1, 3, 5, 5, 10, 20',
            '1, 7, 12, 3, 17, 1, 9, 11, 13, 15, 14, 18, 9, 7, 3, 11, 2, 7, 5, 9, 10, 20'
        ],
        'rezerv' => [
            2,
            4,
            6,
            8,
            10
        ],
        'cask' => [
            9,
            18,
            36,
            72,
            90
        ],
        'denomination' => [
            '0.01',
            '0.02',
            '0.05',
            '0.10',
            '0.20',
            '0.25',
            '0.50',
            '1.00',
            '2.00',
            '2.50',
            '5.00',
            '10.00',
            '20.00',
            '25.00',
            '50.00',
            '100.00'
        ],
        'gamebank' => [
            'slots',
            'little',
            'table_bank',
            'fish'
        ],
        'chanceFirepot1' => [
            1,
            2,
            3,
            4,
            5,
            6,
            7,
            8,
            9,
            10,
            11,
            12,
            13,
            14,
            15,
            16,
            17,
            18,
            19,
            20
        ],
        'chanceFirepot2' => [
            1,
            2,
            3,
            4,
            5,
            6,
            7,
            8,
            9,
            10,
            11,
            12,
            13,
            14,
            15,
            16,
            17,
            18,
            19,
            20
        ],
        'chanceFirepot3' => [
            1,
            2,
            3,
            4,
            5,
            6,
            7,
            8,
            9,
            10,
            11,
            12,
            13,
            14,
            15,
            16,
            17,
            18,
            19,
            20
        ],
        'fireCount1' => [
            '1,1,1,1,1,2,2,2,2,2,3,3,3',
            '1,1,1,2,2,2,3,3,3,3',
            '1,1,2,2,3,3,3'
        ],
        'fireCount2' => [
            '1,1,1,1,1,2,2,2,2,2,3,3,3',
            '1,1,1,2,2,2,3,3,3,3',
            '1,1,2,2,3,3,3'
        ],
        'fireCount3' => [
            '1,1,1,1,1,2,2,2,2,2,3,3,3',
            '1,1,1,2,2,2,3,3,3,3',
            '1,1,2,2,3,3,3'
        ]
    ];

    public function __construct(array $data = [])
    {
        $this->originalData = $data;
        $this->id = $data['id'] ?? 0;
        $this->name = $data['name'];
        $this->shop_id = $data['shop_id'] ?? 0;
        $this->stat_in = $data['stat_in'] ?? 0;
        $this->stat_out = $data['stat_out'] ?? 0;
        $this->bids = $data['bids'] ?? 0;
        $this->denomination = $data['denomination'] ?? 1.0;
        $this->slotViewState = $data['slotViewState'] ?? '';
        $this->bet = $data['bet'] ?? '0.1,0.2,0.5,1,2,5';
        $this->jp_config = $data['jp_config'] ?? [];
        $this->rezerv = $data['rezerv'] ?? 100;
        $this->view = $data['view'] ?? true;
        $this->advanced = $data['advanced'] ?? '';

        // Parse and store lines percent config data from netenet_games.json fields
        $this->setLinesPercentConfigs($data);
    }
    public function get_values($key, $add_empty = false, $add_value = false)
    {
        // Retrieve the base keys from the Game configuration
        $keys_list = Game::$values[$key];

        // By default, labels are the same as keys
        $labels_list = $keys_list;

        // If the key relates to specific match types, use shortNames for labels
        if (strpos($key, 'match_winbonus') > -1 || strpos($key, 'match_winline') > -1 || strpos($key, 'match_winline_bonus') > -1) {
            $labels_list = $this->shortNames;
            $add_value = false;
        }

        // Combine keys and labels, optionally adding an empty "---" placeholder at the start
        if ($add_empty) {
            $combined_array = array_combine(
                array_merge([''], $keys_list),
                array_merge(['---'], $labels_list)
            );
        } else {
            $combined_array = array_combine($keys_list, $labels_list);
        }

        // Prepend a custom value if requested
        if ($add_value) {
            return [$add_value => $add_value] + $combined_array;
        }

        return $combined_array;
    }
    /**
     * Parse lines percent config JSON strings from incoming data
     */
    private function setLinesPercentConfigs(array $data): void
    {
        // Map configuration types to database field names
        $configFields = [
            'spin' => 'lines_percent_config_spin',
            'spin_bonus' => 'lines_percent_config_spin_bonus',
            'bonus' => 'lines_percent_config_bonus',
            'bonus_bonus' => 'lines_percent_config_bonus_bonus'
        ];

        foreach ($configFields as $type => $fieldName) {
            if (isset($data[$fieldName]) && is_string($data[$fieldName])) {
                $parsedConfig = json_decode($data[$fieldName], true);
                if (json_last_error() === JSON_ERROR_NONE && is_array($parsedConfig)) {
                    $this->linesPercentConfigs[$type] = $parsedConfig;
                }
            }
        }

        // Store in jp_config for backward compatibility with existing code
        if (!empty($this->linesPercentConfigs)) {
            $this->jp_config['lines_percent_config'] = $this->linesPercentConfigs;
        }
    }

    // ArrayAccess interface implementation for backward compatibility
    public function offsetExists($offset): bool
    {
        return property_exists($this, $offset) || strpos($offset, 'jp_') === 0;
    }

    public function offsetGet($offset): mixed
    {
        if (strpos($offset, 'jp_') === 0) {
            return $this->$offset ?? null;
        }
        return $this->$offset ?? null;
    }

    public function offsetSet($offset, $value): void
    {
        $this->$offset = $value;
    }

    public function offsetUnset($offset): void
    {
        unset($this->$offset);
    }

    // public function __set($name, $value)
    // {
    //     if (strpos($name, 'jp_') === 0) {
    //         if (substr($name, -7) === '_percent') {
    //             $jpNum = substr($name, 3, -8);
    //             $this->jp_config['jp_' . $jpNum . '_percent'] = $value;
    //         } else {
    //             $jpNum = substr($name, 3);
    //             $this->jp_config['jp_' . $jpNum] = $value;
    //         }
    //     } elseif (property_exists($this, $name)) {
    //         $this->$name = $value;
    //         $this->changedData[$name] = $value;
    //         $this->isModified = true;
    //     }
    // }

    // public function __get($name)
    // {
    //     if (strpos($name, 'jp_') === 0) {
    //         if (substr($name, -7) === '_percent') {
    //             $jpNum = substr($name, 3, -8);
    //             return $this->jp_config['jp_' . $jpNum . '_percent'] ?? 0;
    //         } else {
    //             $jpNum = substr($name, 3);
    //             return $this->jp_config['jp_' . $jpNum] ?? 0;
    //         }
    //     }

    //     return null;
    // }

    public function get_gamebank(string $slotState = ''): float
    {
        $bankKey = $slotState === 'bonus' ? 'bonus_bank' : 'main_bank';
        return $this->jp_config[$bankKey] ?? 1000.0;
    }
    public function get_line_value($data, $index1, $index2, $return_empty = false)
    {
        $data = json_decode($data, true);
        if (isset($data[$index1][$index2])) {
            return $data[$index1][$index2];
        }
        if ($return_empty) {
            return '';
        }
        return 1;
    }
    public function get_lines_percent_config($type)
    {
        $result = [];
        $line_options = [1, 3, 5, 7, 9, 10];

        if ($type == 'spin') {
            // Normal Spin Lines
            foreach ($line_options as $line_num) {
                foreach (Game::$values['random_keys'] as $key => $values) {
                    $result['line' . $line_num][$key] = $this->get_line_value(
                        $this->lines_percent_config_spin,
                        'line' . $line_num,
                        $key
                    );
                }
            }
            // Spin Bonus Lines
            foreach ($line_options as $line_num) {
                foreach (Game::$values['random_keys'] as $key => $values) {
                    $result['line' . $line_num . '_bonus'][$key] = $this->get_line_value(
                        $this->lines_percent_config_spin_bonus,
                        'line' . $line_num . '_bonus',
                        $key
                    );
                }
            }
        }

        if ($type == 'bonus') {
            // Bonus Round Lines
            foreach ($line_options as $line_num) {
                foreach (Game::$values['random_keys'] as $key => $values) {
                    $result['line' . $line_num][$key] = $this->get_line_value(
                        $this->lines_percent_config_bonus,
                        'line' . $line_num,
                        $key
                    );
                }
            }
            // Bonus Round Bonus Lines
            foreach ($line_options as $line_num) {
                foreach (Game::$values['random_keys'] as $key => $values) {
                    $result['line' . $line_num . '_bonus'][$key] = $this->get_line_value(
                        $this->lines_percent_config_bonus_bonus,
                        'line' . $line_num . '_bonus',
                        $key
                    );
                }
            }
        }

        return $result;
    }

    public function increment(string $field, float $amount = 1): void
    {
        if (property_exists($this, $field)) {
            $oldValue = $this->$field ?? 0;
            $this->$field += $amount;

            if ($oldValue !== $this->$field) {
                $this->changedData[$field] = $this->$field;
                $this->isModified = true;
            }
        }
    }

    public function refresh(): void
    {
        // No-op for stateless operation
    }

    // public function tournamentStat(string $slotState, int $userId, float $bet, float $win): void
    // {
    //     if (!isset($this->tournament_stats)) {
    //         $this->tournament_stats = [];
    //     }

    //     $key = $slotState . '_' . $userId;
    //     if (!isset($this->tournament_stats[$key])) {
    //         $this->tournament_stats[$key] = [
    //             'bet' => 0,
    //             'win' => 0,
    //             'count' => 0
    //         ];
    //     }

    //     $this->tournament_stats[$key]['bet'] += $bet;
    //     $this->tournament_stats[$key]['win'] += $win;
    //     $this->tournament_stats[$key]['count']++;
    // }

    public function setGameBank(float $amount, string $operation, string $slotState): void
    {
        $bankKey = $slotState === 'bonus' ? 'bonus_bank' : 'main_bank';
        if (!isset($this->jp_config[$bankKey])) {
            $this->jp_config[$bankKey] = 0;
        }

        if ($operation === 'inc') {
            $this->jp_config[$bankKey] += $amount;
        } else {
            $this->jp_config[$bankKey] -= $amount;
        }
    }

    public function save(): void
    {
        if ($this->isModified) {
            $this->changedData['id'] = $this->id;
        }
    }

    public function hasChanges(): bool
    {
        return $this->isModified;
    }

    public function getChanges(): array
    {
        return $this->changedData;
    }

    public function getState(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'shop_id' => $this->shop_id,
            'stat_in' => $this->stat_in,
            'stat_out' => $this->stat_out,
            'bids' => $this->bids,
            'denomination' => $this->denomination,
            'slotViewState' => $this->slotViewState,
            'bet' => $this->bet,
            'jp_config' => $this->jp_config,
            'rezerv' => $this->rezerv,
            'view' => $this->view,
            'advanced' => $this->advanced
        ];
    }
}
